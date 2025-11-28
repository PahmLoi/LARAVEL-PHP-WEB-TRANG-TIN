<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
	 use HasFactory;
			// ... (bên trong class Category)
		protected $primaryKey = 'category_id';
		protected $fillable = ['name', 'slug', 'description', 'parent_id'];
		public $timestamps = false;
		// Mối quan hệ N-N: Một Chuyên mục có nhiều Bài viết
		public function articles()
		{
			return $this->belongsToMany(Article::class, 'article_categories', 'category_id', 'article_id');
		}

		// Tự tham chiếu (Cha-con)
		public function parent()
		{
			return $this->belongsTo(Category::class, 'parent_id');
		}

		public function children()
		{
			return $this->hasMany(Category::class, 'parent_id');
		}
}
