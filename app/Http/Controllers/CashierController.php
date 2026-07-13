<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function dashboard()
    {
        $todaySales = Sale::whereDate('created_at', today())->get();
        $totalSales = Sale::all();
        
        $todayRevenue = $todaySales->sum('total');
        $totalRevenue = $totalSales->sum('total');
        $todayOrders = $todaySales->count();
        $totalOrders = $totalSales->count();
        
        $recentSales = Sale::with('saleItems')->latest()->take(10)->get();
        $lowStockProducts = Product::where('stock', '<=', 'min_stock')->get();
        
        return view('cashier.dashboard', compact(
            'todayRevenue',
            'totalRevenue',
            'todayOrders',
            'totalOrders',
            'recentSales',
            'lowStockProducts'
        ));
    }

    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $products = Product::where('is_active', true)->with('category')->get();
        
        return view('cashier.index', compact('categories', 'products'));
    }

    public function getProductsByCategory($categoryId)
    {
        if ($categoryId == 'all') {
            $products = Product::where('is_active', true)->with('category')->get();
        } else {
            $products = Product::where('category_id', $categoryId)
                ->where('is_active', true)
                ->with('category')
                ->get();
        }
        
        return response()->json($products);
    }

    public function storeSale(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'order_type' => 'required|in:dine_in,take_away',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'service_charge' => 'nullable|numeric|min:0',
            'take_away_fee' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,debit,credit,transfer',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        
        try {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(Sale::count() + 1, 4, '0', STR_PAD_LEFT);
            
            $subtotal = collect($validated['items'])->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });
            
            $discount = $validated['discount'] ?? 0;
            $tax = $validated['tax'] ?? 0;
            $serviceCharge = $validated['service_charge'] ?? 0;
            $takeAwayFee = $validated['take_away_fee'] ?? ($validated['order_type'] === 'take_away' ? 5000 : 0);
            
            $total = $subtotal - $discount + $tax + $serviceCharge + $takeAwayFee;
            $paidAmount = $validated['paid_amount'];
            $changeAmount = $paidAmount - $total;
            
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => auth()->check() ? auth()->id() : null,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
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
                'status' => 'completed',
            ]);
            
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $product->name,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
                
                // Update stock
                $product->decrement('stock', $item['quantity']);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'sale' => $sale->load('saleItems'),
                'message' => 'Sale completed successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error processing sale: ' . $e->getMessage()
            ], 500);
        }
    }

    public function printReceipt($saleId)
    {
        $sale = Sale::with('saleItems', 'user')->findOrFail($saleId);
        
        return view('cashier.receipt', compact('sale'));
    }

    public function getCategories()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        return response()->json($categories);
    }

    public function getProducts()
    {
        $products = Product::where('is_active', true)->with('category')->get();
        return response()->json($products);
    }
}
