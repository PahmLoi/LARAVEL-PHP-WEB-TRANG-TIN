<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->latest('category_id')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->get();
        return view('admin.categories.form', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,category_id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Đã tạo chuyên mục mới.');
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')->where('category_id', '!=', $category->category_id)->get();
        return view('admin.categories.form', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:categories,slug,' . $category->category_id . ',category_id',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,category_id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật chuyên mục.');
    }

    public function destroy(Category $category)
    {
        // (Cần thêm logic kiểm tra nếu chuyên mục có bài viết/con)
        try {
            $category->delete();
            return redirect()->route('admin.categories.index')->with('success', 'Đã xóa chuyên mục.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.categories.index')->with('error', 'Không thể xóa chuyên mục này vì nó đang được sử dụng.');
        }
    }
}