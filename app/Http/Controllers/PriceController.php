<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PriceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('prices.index', compact('products', 'search'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $newPrice = (int) $validated['price'];

        DB::transaction(function () use ($product, $newPrice) {
            if ($newPrice !== $product->current_price) {
                PriceHistory::create([
                    'product_id' => $product->id,
                    'price' => $newPrice,
                ]);

                $product->update([
                    'current_price' => $newPrice,
                ]);
            }
        });

        return redirect()
            ->route('prices.index')
            ->with('success', 'Product price updated successfully.');
    }
}
