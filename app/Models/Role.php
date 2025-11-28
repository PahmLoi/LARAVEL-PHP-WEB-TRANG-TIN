<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * Chỉ định khóa chính (vì chúng ta không dùng 'id').
     */
    protected $primaryKey = 'role_id';

    /**
     * Báo cho Laravel biết bảng này không có cột created_at/updated_at.
     */
    public $timestamps = false;

    /**
     * Mối quan hệ 1-N: Một Vai trò (Role) có nhiều Người dùng (User)
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}