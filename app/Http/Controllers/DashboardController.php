<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'total_stock' => (int) Product::sum('stock'),
            'total_value' => (float) Product::selectRaw('COALESCE(SUM(stock * price), 0) as total')->value('total'),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
        ];

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest('movement_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact('stats', 'lowStockProducts', 'recentMovements'));
    }
}
