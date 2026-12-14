<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->paginate(10);

        return view('promotions.index', compact('promotions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'discount_type' => ['required', Rule::in(['nominal', 'percentage'])],
            'discount_value' => [
                'required',
                'numeric',
                'gt:0',
                Rule::when(
                    $request->input('discount_type') === 'percentage',
                    ['lte:100']
                ),
            ],
        ]);

        $validated['is_active'] = true;

        Promotion::create($validated);

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil ditambahkan.');
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'discount_type' => ['required', Rule::in(['nominal', 'percentage'])],
            'discount_value' => [
                'required',
                'numeric',
                'gt:0',
                Rule::when(
                    $request->input('discount_type') === 'percentage',
                    ['lte:100']
                ),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $promotion->update($validated);

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->update([
            'is_active' => false,
        ]);

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil dinonaktifkan.');
    }
}