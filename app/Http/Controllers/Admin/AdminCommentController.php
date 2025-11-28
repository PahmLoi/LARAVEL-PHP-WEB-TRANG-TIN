<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class AdminCommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with('article', 'user')
                            ->orderBy('created_at', 'desc')
                            ->paginate(20);
                            
        return view('admin.comments.index', compact('comments'));
    }

    public function update(Request $request, Comment $comment)
    {
        // Đây là chức năng 'Duyệt' hoặc 'Từ chối'
        $validated = $request->validate([
            'status' => 'required|in:approved,pending,spam,rejected'
        ]);

        $comment->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái bình luận.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Đã xóa bình luận.');
    }
}