<?php

use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminDashboardController;
// Dùng cho route model binding (nếu cần)
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Models\Article;
use App\Models\Category;

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCommentController;
use App\Http\Controllers\Admin\AdminUserController; 
use App\Http\Controllers\Admin\AdminSettingController;
// ========== ĐÂY LÀ TRANG CHỦ MỚI CỦA BẠN ==========
// Nó sẽ gọi hàm index() trong ArticleController
Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/search', [ArticleController::class, 'search'])->name('search');

// ========== CÁC ROUTE KHÁC CỦA TIN TỨC ==========
Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/chuyen-muc/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::post('/bai-viet/{article_id}/comments', [CommentController::class, 'store'])->name('comments.store');


// ========== CÁC ROUTE CỦA BREEZE (Đăng nhập/Đăng ký) ==========
//Route::get('/dashboard', function () {

    // Copy logic lấy dữ liệu từ ArticleController
  //  $articles = Article::where('status', 'published')
  //                      ->with('author', 'categories')
  //                      ->latest('published_at')
   //                     ->paginate(10);

   // $categories = Category::whereNull('parent_id')
   //                     ->limit(5)
    //                    ->get();

    // Gửi dữ liệu ($articles, $categories) tới view 'dashboard'
 //   return view('dashboard', compact('articles', 'categories')); 

//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Đây là khu vực dành riêng cho Quản trị viên và Biên tập viên
|
*/
Route::middleware(['auth', 'admin.role'])->prefix('admin')->name('admin.')->group(function () {

    // Trang Dashboard chính của Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD cho Bài Viết
    Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [AdminArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

    // (Sau này bạn có thể thêm route quản lý Comments, Categories... ở đây)
    //CRUD Chuyên mục
    // 'except' => ['show'] vì chúng ta không cần trang "xem" chi tiết chuyên mục
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    //Quản lý Bình luận
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::patch('comments/{comment}', [AdminCommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    Route::middleware(['super.admin'])->group(function () {
        
        // Quản lý Người dùng
        // 'only' => [...] có nghĩa là chúng ta chỉ tạo các route này.
        // Chúng ta không cần route 'create' hoặc 'store' vì user được tạo qua trang Đăng ký.
        Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update']);

        // Quản lý Cấu hình
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [AdminSettingController::class, 'store'])->name('settings.store');
    });
    // Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
});