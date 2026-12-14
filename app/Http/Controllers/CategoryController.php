<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\ActivityLogger;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('slug', '!=', 'minuman')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category = Category::create($data);

        ActivityLogger::record(
            'created',
            'categories',
            'Menambahkan kategori: ' . $category->name,
            $category,
            [
                'name' => $category->name,
                'slug' => $category->slug,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $oldData = [
            'name' => $category->name,
            'slug' => $category->slug,
        ];

        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        ActivityLogger::record(
            'updated',
            'categories',
            'Memperbarui kategori: ' . $category->name,
            $category,
            [
                'before' => $oldData,
                'after' => [
                    'name' => $category->name,
                    'slug' => $category->slug,
                ],
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        $categoryName = $category->name;
        $categoryId = $category->id;

        $category->delete();

        ActivityLogger::record(
            'deleted',
            'categories',
            'Menghapus kategori: ' . $categoryName,
            null,
            [
                'category_id' => $categoryId,
                'name' => $categoryName,
            ]
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}