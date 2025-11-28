<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    
    // Chỉ định khóa chính nếu không phải là 'id'
    
    protected $primaryKey = 'article_id';
    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Mối quan hệ 1-N (ngược): Một bài viết thuộc về 1 Tác giả
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'user_id');
    }

    // Mối quan hệ 1-N: Một bài viết có nhiều Bình luận
    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id');
    }

    // Mối quan hệ 1-1: Một bài viết có 1 SEO_Metadata
    public function seo()
    {
        return $this->hasOne(SeoMetadata::class, 'article_id');
    }

    // Mối quan hệ N-N: Một bài viết thuộc nhiều Chuyên mục
    public function categories()
    {
        // Tên bảng nối, khóa ngoại 1, khóa ngoại 2
        return $this->belongsToMany(Category::class, 'article_categories', 'article_id', 'category_id');
    }

    // Mối quan hệ N-N: Một bài viết có nhiều Thẻ
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'article_tags', 'article_id', 'tag_id');
    }
}
