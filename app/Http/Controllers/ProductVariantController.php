<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $product->load('variants.options');

        return view('products.variants.index', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'is_required' => ['nullable', 'boolean'],
            'options' => ['required', 'array', 'min:1'],
            'options.*.name' => ['required', 'string', 'max:100'],
            'options.*.additional_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $product) {
            $variant = $product->variants()->create([
                'name' => $validated['name'],
                'is_required' => $validated['is_required'] ?? false,
                'is_active' => true,
            ]);

            foreach ($validated['options'] as $option) {
                $variant->options()->create([
                    'name' => $option['name'],
                    'additional_price' => $option['additional_price'],
                    'is_active' => true,
                ]);
            }
        });

        return redirect()
            ->route('products.variants.index', $product->id)
            ->with('success', 'Kelompok varian berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        $variant->update([
            'name' => $validated['name'],
            'is_required' => $validated['is_required'] ?? false,
        ]);

        return redirect()
            ->route('products.variants.index', $product->id)
            ->with('success', 'Kelompok varian berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $variant->delete();

        return redirect()
            ->route('products.variants.index', $product->id)
            ->with('success', 'Kelompok varian berhasil dihapus.');
    }

    public function updateOption(Request $request, Product $product, ProductVariant $variant, ProductVariantOption $option)
    {
        abort_unless($variant->product_id === $product->id, 404);
        abort_unless($option->product_variant_id === $variant->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'additional_price' => ['required', 'numeric', 'min:0'],
        ]);

        $option->update($validated);

        return redirect()
            ->route('products.variants.index', $product->id)
            ->with('success', 'Pilihan varian berhasil diperbarui.');
    }

    public function destroyOption(Product $product, ProductVariant $variant, ProductVariantOption $option)
    {
        abort_unless($variant->product_id === $product->id, 404);
        abort_unless($option->product_variant_id === $variant->id, 404);

        $option->delete();

        return redirect()
            ->route('products.variants.index', $product->id)
            ->with('success', 'Pilihan varian berhasil dihapus.');
    }
}