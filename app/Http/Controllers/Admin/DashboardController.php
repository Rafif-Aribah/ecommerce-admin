<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $lowStockProducts = Product::where('stock', '<', 5)->count();
        $activeProducts = Product::where('is_active', true)->count();

        $recentProducts = Product::latest()->take(5)->get();
        $topProducts = Product::orderBy('views_count', 'desc')->take(5)->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'lowStockProducts' => $lowStockProducts,
            'activeProducts' => $activeProducts,
            'recentProducts' => $recentProducts,
            'topProducts' => $topProducts,
        ]);
    }
}
