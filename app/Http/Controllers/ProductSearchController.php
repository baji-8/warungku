<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $products = collect();

        if ($search !== '') {
            $products = Product::with('category')
                ->where('name', 'like', "%{$search}%")
                ->orderBy('name')
                ->get();
        }

        return view('product-search.index', compact(
            'products',
            'search'
        ));
    }
}
