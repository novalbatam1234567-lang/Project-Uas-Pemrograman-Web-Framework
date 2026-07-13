<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Product;

class DashboardController extends Controller
{
    public function getStats(Request $request): JsonResponse
    {
        // 1. Summary Stats
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total');
        
        $totalHpp = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->sum(DB::raw('sale_items.quantity * COALESCE(products.cost_price, 0)'));
            
        $totalProfit = $totalRevenue - $totalHpp;

        $financialStats = [
            'total_penjualan' => $totalSales,
            'total_nilai_akhir' => $totalRevenue,
            'total_hpp' => $totalHpp,
            'total_profit' => $totalProfit,
        ];

        // 2. Top 3 Categories (for Doughnut Charts)
        // Find top 3 categories by items sold
        $topCategories = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.id', 'categories.name as title', DB::raw('SUM(sale_items.quantity) as laku'), DB::raw('SUM(sale_items.subtotal) as amount'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('laku')
            ->take(3)
            ->get();

        $donutCharts = [];
        foreach ($topCategories as $cat) {
            // Get total remaining stock for this category
            $sisa = Product::where('category_id', $cat->id)->sum('stock');
            
            $totalItems = $cat->laku + $sisa;
            $percentLaku = $totalItems > 0 ? round(($cat->laku / $totalItems) * 100) : 0;
            
            $donutCharts[] = [
                'title' => $cat->title,
                'amount' => $cat->amount,
                'percent' => $percentLaku,
                'data' => [
                    ['name' => 'Laku', 'value' => (int)$cat->laku],
                    ['name' => 'Sisa', 'value' => (int)$sisa]
                ]
            ];
        }

        // 3. Inventory Data & Best Sellers (Top 10 Products by Sold Quantity)
        $topProducts = DB::table('products')
            ->select('products.name', 'products.stock as akhir')
            ->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->selectRaw('COALESCE(SUM(sale_items.quantity), 0) as terjual')
            ->groupBy('products.id', 'products.name', 'products.stock')
            ->orderByDesc('terjual')
            ->take(10)
            ->get();

        $inventoryData = [];
        $bestSellersData = [];
        
        $totalSoldAllItems = DB::table('sale_items')->sum('quantity');

        foreach ($topProducts as $prod) {
            $awal = $prod->akhir + $prod->terjual;
            $inventoryData[] = [
                'name' => $prod->name,
                'awal' => (int)$awal,
                'terjual' => (int)$prod->terjual,
                'akhir' => (int)$prod->akhir
            ];
            
            $percent = $totalSoldAllItems > 0 ? round(($prod->terjual / $totalSoldAllItems) * 100) : 0;
            $status = 'Barang Tidak Laku';
            if ($percent >= 10) $status = 'Barang Sangat Laku';
            else if ($percent >= 5) $status = 'Barang Laku';
            
            $bestSellersData[] = [
                'name' => $prod->name,
                'percent' => $percent,
                'label' => "{$status}: {$percent}%"
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'financialStats' => $financialStats,
                'donutCharts' => $donutCharts,
                'inventoryData' => $inventoryData,
                'bestSellersData' => $bestSellersData,
            ]
        ]);
    }
}
