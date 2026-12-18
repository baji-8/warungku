<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\PriceHistory;
use Illuminate\Support\Facades\DB;

class QuickAddController extends Controller
{
    public function index()
    {
        return view('quick-add.index');
    }

    public function parse(Request $request)
    {
        $validated = $request->validate([
            'input' => ['required', 'string', 'max:255'],
        ]);

        $input = trim($validated['input']);

        if (!preg_match('/^(.+?)\s+(\d+(?:[.,]\d+)?)\s*(k|rb)?$/i', $input, $matches)) {
            return back()
                ->withInput()
                ->withErrors([
                    'input' => 'Format tidak valid. Contoh: minyak goreng 15k',
                ]);
        }

        $productName = trim($matches[1]);
        $amount = str_replace(',', '.', $matches[2]);
        $suffix = strtolower($matches[3] ?? '');

        if ($suffix === 'k' || $suffix === 'rb') {
            $price = (int) round((float) $amount * 1000);
        } else {
            $price = (int) str_replace('.', '', $amount);
        }

        if ($price <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'input' => 'Harga harus lebih besar dari 0.',
                ]);
        }

        
$matchedProducts = Product::whereRaw(
    'LOWER(name) = ?',
    [mb_strtolower($productName)]
)->get();

if ($matchedProducts->isEmpty()) {
    DB::transaction(function () use ($productName, $price) {
        $product = Product::create([
            'name' => $productName,
            'unit' => 'Belum diatur',
            'category_id' => null,
            'current_price' => $price,
            'description' => null,
        ]);

        PriceHistory::create([
            'product_id' => $product->id,
            'price' => $price,
        ]);
    });

    return redirect()
        ->route('quick-add.index')
        ->with('success', "Produk {$productName} berhasil ditambahkan.");
}

return back()->with('parsed_product', [
    'name' => $productName,
    'price' => $price,
    'matched_products' => $matchedProducts,
]);

    }

    
public function updatePrice(Request $request)
{
    $validated = $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'price' => ['required', 'integer', 'min:1'],
    ]);

    $product = Product::findOrFail($validated['product_id']);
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
        ->route('quick-add.index')
        ->with('success', 'Harga produk berhasil diperbarui.');
}

}
