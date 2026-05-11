<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $categoryId = $request->get('category');

        $productsQuery = Product::with('category')->where('stock', '>', 0);
        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }
        $products = $productsQuery->get();

        return view('pos.index', compact('categories', 'products', 'categoryId'));
    }

    public function getProducts(Request $request)
    {
        $categoryId = $request->get('category');
        $search     = $request->get('search');

        $query = Product::with('category')->where('stock', '>', 0);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->get());
    }
}
