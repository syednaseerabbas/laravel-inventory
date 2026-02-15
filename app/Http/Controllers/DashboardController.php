<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'reorder_level')->count();
        $totalValue = Product::sum(DB::raw('quantity * unit_price'));
        $recentTransactions = Transaction::where('created_at', '>=', now()->subHours(24))->count();

        return response()->json([
            'total_products' => $totalProducts,
            'low_stock_products' => $lowStockProducts,
            'total_inventory_value' => round($totalValue, 2),
            'recent_transactions_24h' => $recentTransactions,
        ]);
    }

    public function categoryDistribution()
    {
        $distribution = Category::withCount('products')
            ->with(['products' => function ($query) {
                $query->select('category_id', DB::raw('SUM(quantity * unit_price) as total_value'))
                    ->groupBy('category_id');
            }])
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'product_count' => $category->products_count,
                    'total_value' => $category->products->sum('total_value'),
                ];
            });

        return response()->json($distribution);
    }

    public function transactionTrends(Request $request)
    {
        $days = $request->input('days', 30);

        $trends = Transaction::where('created_at', '>=', now()->subDays($days))
            ->select(
                DB::raw('DATE(created_at) as date'),
                'type',
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($transactions, $date) {
                return [
                    'date' => $date,
                    'stock_in' => $transactions->where('type', 'in')->sum('total_quantity'),
                    'stock_out' => $transactions->where('type', 'out')->sum('total_quantity'),
                    'adjustments' => $transactions->where('type', 'adjustment')->sum('total_quantity'),
                ];
            })
            ->values();

        return response()->json($trends);
    }

    public function topProducts(Request $request)
    {
        $limit = $request->input('limit', 10);

        $products = Product::select('id', 'name', 'sku', DB::raw('quantity * unit_price as total_value'))
            ->orderByDesc('total_value')
            ->limit($limit)
            ->get();

        return response()->json($products);
    }

    public function lowStockAlert()
    {
        $products = Product::whereColumn('quantity', '<=', 'reorder_level')
            ->with(['category', 'supplier'])
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $product->quantity,
                    'reorder_level' => $product->reorder_level,
                    'category' => $product->category->name,
                    'supplier' => $product->supplier->name,
                ];
            });

        return response()->json($products);
    }
}
