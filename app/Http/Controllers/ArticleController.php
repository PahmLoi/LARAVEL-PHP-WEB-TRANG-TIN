<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category; // <-- THÊM DÒNG NÀY
use Illuminate\Http\Request; // <-- THÊM DÒNG NÀY

class ArticleController extends Controller
{
    // Hiển thị danh sách bài viết (trang chủ)
    public function index()
    {
        // Lấy 10 bài viết đã xuất bản, mới nhất lên trước
        $articles = Article::where('status', 'published')
                            ->with('author', 'categories') // Tải sẵn (eager load) để tối ưu
                            ->latest('published_at')
                            ->paginate(10);
        
        // Lấy 5 chuyên mục cha để hiển thị trên menu
        $categories = Category::whereNull('parent_id')
                              ->withCount('articles') // Đếm số bài viết trong mỗi chuyên mục
                              ->limit(5)
                              ->get();

        // Trả về view 'home' với cả $articles và $categories
        return view('home', compact('articles', 'categories'));
    }

    // Hiển thị chi tiết 1 bài viết
    public function show($slug)
{
    // 1. Lấy bài viết
    $article = Article::where('slug', $slug)
                      ->where('status', 'published')
                      ->with('author', 'categories', 'tags') // Tải các quan hệ cơ bản
                      ->firstOrFail();

    // 2. Tải các chuyên mục cho thanh menu (giống trang chủ)
    $categories = Category::whereNull('parent_id')
                          ->withCount('articles')
                          ->limit(5)
                          ->get();

    // 3. Tải các bình luận (Đã tối ưu cho bình luận lồng nhau)
    // Chỉ tải bình luận gốc (parent_id = null)
    // và tải các 'replies' (câu trả lời) của chúng
    $article->load(['comments' => function ($query) {
        $query->whereNull('parent_id')
              ->where('status', 'approved') // Chỉ lấy bình luận đã duyệt
              ->with('user', 'replies.user') // Tải user của bình luận gốc VÀ user của replies
              ->orderBy('created_at', 'desc'); // Mới nhất lên đầu
    }]);

    // 4. (Tùy chọn) Lấy bài đọc nhiều cho sidebar
    $popularArticles = Article::where('status', 'published')
                                ->orderBy('view_count', 'desc')
                                ->limit(3)
                                ->get();

    // 5. Trả về view với đầy đủ dữ liệu
    return view('articles.show', compact('article', 'categories', 'popularArticles'));
}

    /**
     * THÊM HÀM MỚI: Xử lý tìm kiếm
     */
    public function search(Request $request)
    {
        // 1. Lấy từ khóa tìm kiếm từ ?query=...
        $query = $request->input('query');

        // 2. Kiểm tra nếu không có từ khóa thì quay lại
        if (!$query) {
            return redirect()->route('home');
        }

        // 3. Tìm kiếm trong CSDL
        $articles = Article::where('status', 'published')
                            // Tìm trong Tiêu đề
                            ->where('title', 'LIKE', "%{$query}%") 
                            // Hoặc tìm trong Nội dung
                            ->orWhere('content', 'LIKE', "%{$query}%") 
                            ->with('author', 'categories')
                            ->latest('published_at')
                            ->paginate(10);

        // 4. Trả về một view MỚI là 'search.blade.php'
        return view('search', compact('articles', 'query'));
    }
}