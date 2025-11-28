<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    /**
     * Chỉ định khóa chính (vì chúng ta không dùng 'id').
     */
    protected $primaryKey = 'tag_id';

    /**
     * Báo cho Laravel biết bảng này không có cột created_at/updated_at.
     */
    public $timestamps = false;

    /**
     * Mối quan hệ N-N (ngược): Một Thẻ (Tag) có nhiều Bài viết
     */
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_tags', 'tag_id', 'article_id');
    }
}