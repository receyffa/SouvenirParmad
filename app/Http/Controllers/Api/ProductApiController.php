<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductApiController extends Controller
{
    // Menampilkan semua produk dan fitur pencarian
    public function index(Request $request)
    {
        $products = Product::latest();

        if ($request->filled('search')) {
            $products->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        }

        return ProductResource::collection($products->get());
    }

    // Menambahkan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:Pakaian,Aksesoris,Alat Tulis,Drinkware',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::lower(Str::random(5));

        $product = Product::create($validated);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail produk
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    // Mengubah produk
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|in:Pakaian,Aksesoris,Alat Tulis,Drinkware',
            'price' => 'sometimes|required|integer|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return new ProductResource($product);
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(null, 204);
    }
}
