<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $search = request('search');

        $products = Product::with('category')
            ->where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        unset($data['image']);

        $product = Product::create($data);

        ActivityLogger::record(
            'created',
            'products',
            'Menambahkan produk: ' . $product->name,
            $product,
            [
                'name' => $product->name,
                'sku' => $product->sku,
                'sell_price' => $product->sell_price,
                'stock' => $product->stock,
            ]
        );

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        $oldData = [
            'name' => $product->name,
            'sku' => $product->sku,
            'sell_price' => $product->sell_price,
            'stock' => $product->stock,
        ];

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        unset($data['image']);

        $product->update($data);

        ActivityLogger::record(
            'updated',
            'products',
            'Mengubah produk: ' . $product->name,
            $product,
            [
                'before' => $oldData,
                'after' => [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'sell_price' => $product->sell_price,
                    'stock' => $product->stock,
                ],
            ]
        );

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $productData = [
            'name' => $product->name,
            'sku' => $product->sku,
        ];

        $product->delete();

        ActivityLogger::record(
            'deleted',
            'products',
            'Menghapus produk: ' . $productData['name'],
            $product,
            $productData
        );

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}