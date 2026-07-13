<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Sale::query()->with(['customer', 'user', 'saleItems.product']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => SaleResource::collection($sales),
            'meta' => [
                'current_page' => $sales->currentPage(),
                'per_page' => $sales->perPage(),
                'total' => $sales->total(),
                'last_page' => $sales->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'order_type' => 'required|in:dine_in,take_away',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'service_charge' => 'nullable|numeric|min:0',
            'take_away_fee' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,debit,credit,transfer',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = collect($validated['items'])->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            $discount = $validated['discount'] ?? 0;
            $tax = $validated['tax'] ?? ($subtotal * 0.1);
            $serviceCharge = $validated['service_charge'] ?? ($subtotal * 0.05);
            $takeAwayFee = $validated['take_away_fee'] ?? ($validated['order_type'] === 'take_away' ? 5000 : 0);
            $total = $subtotal - $discount + $tax + $serviceCharge + $takeAwayFee;
            $paidAmount = $validated['paid_amount'];
            $changeAmount = $paidAmount - $total;

            $sale = Sale::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Sale::count() + 1, 4, '0', STR_PAD_LEFT),
                'user_id' => auth()->id(),
                'customer_id' => $validated['customer_id'],
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'order_type' => $validated['order_type'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'service_charge' => $serviceCharge,
                'take_away_fee' => $takeAwayFee,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'completed',
            ]);

            foreach ($validated['items'] as $item) {
                $sale->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => null, // Will be filled from relationship
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => new SaleResource($sale->fresh()->load(['customer', 'user', 'saleItems.product'])),
                'message' => 'Sale created successfully',
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Sale $sale): JsonResponse
    {
        $sale->load(['customer', 'user', 'saleItems.product']);

        return response()->json([
            'success' => true,
            'data' => new SaleResource($sale),
        ]);
    }

    public function update(Request $request, Sale $sale): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $sale->update($validated);

        return response()->json([
            'success' => true,
            'data' => new SaleResource($sale->fresh()->load(['customer', 'user', 'saleItems.product'])),
            'message' => 'Sale updated successfully',
        ]);
    }

    public function destroy(Sale $sale): JsonResponse
    {
        $sale->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sale deleted successfully',
        ]);
    }

    public function getStats(Request $request): JsonResponse
    {
        $query = Sale::query();

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->get();

        $totalSales = $sales->count();
        $totalRevenue = $sales->sum('total');
        $totalDiscount = $sales->sum('discount');
        $averageOrderValue = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        $salesByPaymentMethod = $sales->groupBy('payment_method')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('total'),
            ];
        });

        $salesByOrderType = $sales->groupBy('order_type')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('total'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'total_sales' => $totalSales,
                'total_revenue' => $totalRevenue,
                'total_discount' => $totalDiscount,
                'average_order_value' => $averageOrderValue,
                'sales_by_payment_method' => $salesByPaymentMethod,
                'sales_by_order_type' => $salesByOrderType,
            ],
        ]);
    }
}
