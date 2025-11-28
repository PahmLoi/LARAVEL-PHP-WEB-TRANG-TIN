<?php

namespace App\Http\Controllers;

use App\Models\Comment; // Import model Comment
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth để kiểm tra đăng nhập

class CommentController extends Controller
{
    /**
     * Lưu một bình luận mới vào CSDL.
     */
    public function store(Request $request, $article_id)
    {
        // ===== 1. Validation (Kiểm tra dữ liệu) =====

        // Quy tắc chung: ai cũng phải nhập nội dung
        $rules = [
            'content' => 'required|string|min:3|max:1000',
        ];

        // Nếu là khách (guest), bắt buộc thêm Tên và Email
        if (!Auth::check()) {
            $rules['author_name'] = 'required|string|max:100';
            $rules['author_email'] = 'required|email|max:100';
        }

        // Chạy validation
        $validatedData = $request->validate($rules);


        // ===== 2. Tạo Bình Luận =====
        $comment = new Comment;
        $comment->article_id = $article_id;
        $comment->content = $validatedData['content'];

        // Mặc định là 'pending' (chờ duyệt)
        $comment->status = 'pending'; 

        // ===== 3. Xử lý thông tin Tác giả (User vs Guest) =====
        if (Auth::check()) {
            // Người dùng đã đăng nhập
            $comment->user_id = Auth::id(); // Lấy user_id của người đang đăng nhập
        } else {
            // Khách
            $comment->author_name = $validatedData['author_name'];
            $comment->author_email = $validatedData['author_email'];
        }

        // ===== 4. Lưu vào CSDL =====
        $comment->save();


        // ===== 5. Chuyển hướng trở lại =====
        // Quay lại trang bài viết với một thông báo thành công
        return redirect()->back()->with(
            'success_message', 
            'Bình luận của bạn đã được gửi và đang chờ duyệt!'
        );
    }
}
