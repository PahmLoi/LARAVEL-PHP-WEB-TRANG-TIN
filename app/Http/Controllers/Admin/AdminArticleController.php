<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    // Hiển thị danh sách bài viết
    public function index()
    {
        $articles = Article::with('author', 'categories')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    // Hiển thị form tạo bài mới
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.form', compact('categories', 'tags'));
    }

    // Lưu bài viết mới vào CSDL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending_review,published',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,category_id', // Đảm bảo category tồn tại
            'featured_image_url' => 'nullable|url',
        ]);

        $article = new Article($validated);
        $article->author_id = Auth::id();
        $article->slug = Str::slug($validated['title']); // Tự tạo slug
        // (Bạn cần thêm logic kiểm tra slug trùng lặp ở đây nếu muốn)

        $article->save();

        // Gán chuyên mục
        if (!empty($validated['categories'])) {
            $article->categories()->sync($validated['categories']);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Đã tạo bài viết thành công!');
    }

    // Hiển thị form chỉnh sửa
    public function edit(Article $article)
    {
        $categories = Category::all();
        $tags = Tag::all();
        // Lấy ID các chuyên mục mà bài viết này đang có
        $articleCategoryIds = $article->categories->pluck('category_id')->toArray();

        return view('admin.articles.form', compact('article', 'categories', 'tags', 'articleCategoryIds'));
    }

    // Cập nhật bài viết
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending_review,published',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,category_id',
            'featured_image_url' => 'nullable|url',
        ]);

        $article->fill($validated);
        $article->slug = Str::slug($validated['title']); // Cập nhật slug
        $article->save();

        // Cập nhật chuyên mục
        if (!empty($validated['categories'])) {
            $article->categories()->sync($validated['categories']);
        } else {
            $article->categories()->detach(); // Xóa hết nếu không chọn gì
        }

        return redirect()->route('admin.articles.index')->with('success', 'Đã cập nhật bài viết thành công!');
    }

    // Xóa bài viết
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Đã xóa bài viết!');
    }
}