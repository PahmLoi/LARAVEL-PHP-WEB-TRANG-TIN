<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Comment extends Model
{
	use HasFactory;
    // ... (bên trong class Comment)
	protected $primaryKey = 'comment_id';
	protected $fillable = [
        'article_id',
        'user_id',
        'author_name',
        'author_email',
        'content',
        'parent_id',
        'status', // Mặc dù status nên do admin quản lý
    ];
	public const UPDATED_AT = null;
	// Mối quan hệ 1-N (ngược): Một bình luận thuộc về 1 Bài viết
	public function article()
	{
		return $this->belongsTo(Article::class, 'article_id');
	}

	// Mối quan hệ 1-N (ngược): Một bình luận thuộc về 1 User
	public function user()
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	// Tự tham chiếu (Bình luận trả lời)
	public function parent()
	{
		return $this->belongsTo(Comment::class, 'parent_id');
	}

	public function replies()
	{
		return $this->hasMany(Comment::class, 'parent_id');
	}
}
