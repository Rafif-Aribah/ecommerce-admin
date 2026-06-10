<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products with pagination
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 15);
        $category = $request->query('category');
        $search = $request->query('search');

        $query = Product::with('category')->where('is_active', true);

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhere('sku', 'like', "%$search%");
            });
        }

        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'last_page' => $products->lastPage(),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
            ],
        ]);
    }

    /**
     * Get single product by ID
     */
    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product || !$product->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        // Increment views count
        $product->increment('views_count');

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    /**
     * Get products by category
     */
    public function byCategory($categoryId)
    {
        $category = Category::find($categoryId);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan',
            ], 404);
        }

        $products = Product::where('category_id', $categoryId)
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'data' => $products,
        ]);
    }

    /**
     * Get products with low stock
     */
    public function lowStock()
    {
        $products = Product::where('stock', '<', 5)
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Get top products by views
     */
    public function topProducts($limit = 10)
    {
        $products = Product::where('is_active', true)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $search = $request->query('q');

        if (!$search || strlen($search) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Pencarian minimal 2 karakter',
            ], 400);
        }

        $products = Product::where('is_active', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhere('sku', 'like', "%$search%");
            })
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'query' => $search,
            'count' => count($products),
            'data' => $products,
        ]);
    }
}
