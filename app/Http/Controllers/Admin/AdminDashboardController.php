<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles' => Article::count(),
            'comments' => Comment::count(),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'users' => User::count(),
        ];
        
        // (MỚI) Gửi $stats ra view
        return view('admin.dashboard', compact('stats'));
    }
}