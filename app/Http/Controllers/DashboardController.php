<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\PriceHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $priceUpdates = PriceHistory::count();

        // Jumlah produk yang memiliki perubahan harga
        // dalam 7 hari terakhir.
        $latestPrices = PriceHistory::where(
            'created_at',
            '>=',
            now()->subDays(7)
        )
        ->distinct('product_id')
        ->count('product_id');

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'priceUpdates',
            'latestPrices'
        ));
    }
}
