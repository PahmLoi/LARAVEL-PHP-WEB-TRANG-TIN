<?php

namespace App\Models;

// KHÔNG SỬ DỤNG: use Illuminate\Database\Eloquent\Model;
// SỬ DỤNG CLASS NÀY:
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- ĐÂY LÀ CHỖ SỬA QUAN TRỌNG

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable // <-- VÀ SỬA Ở ĐÂY
{
    use HasFactory, Notifiable;

    /**
     * Chỉ định khóa chính (vì chúng ta không dùng 'id').
     */
    protected $primaryKey = 'user_id';

    /**
     * Tên cột chứa mật khẩu.
     * Mặc định là 'password', nhưng CSDL của chúng ta là 'password_hash'
     */
    protected $hidden = [
        'password_hash', // <-- Thêm dòng này
        //'remember_token',
    ];

    /**
     * The attributes that are mass assignable.
     * (Các trường Breeze cần)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name', // <-- Đổi 'name' thành 'full_name'
        'email',
        'username',
        'password_hash', // <-- Đổi 'password' thành 'password_hash'
        'role_id', // <-- Thêm role_id
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        //'email_verified_at' => 'datetime',
        'password_hash' => 'hashed', // <-- Báo cho Laravel biết cột này đã được hash
    ];

    /**
     * Lấy đúng tên cột mật khẩu khi xác thực.
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

	/**
	 * Lấy tên của cột "password" trong CSDL.
	 * (Ghi đè phương thức mặc định)
	 */
	public function getAuthPasswordName()
	{
		return 'password_hash'; // <-- Báo cho Laravel biết tên cột là 'password_hash'
	}
    // ===================================================
    // CÁC MỐI QUAN HỆ MÀ CHÚNG TA ĐÃ ĐỊNH NGHĨA
    // ===================================================

    /**
     * Mối quan hệ 1-N: Một User viết nhiều Bài viết
     */
    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id', 'user_id');
    }

    /**
     * Mối quan hệ 1-N (ngược): Một User thuộc về 1 Vai trò
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Mối quan hệ 1-N: Một User có nhiều Bình luận
     */
    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }
}