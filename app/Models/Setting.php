<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    /**
     * Báo cho Laravel biết bảng của chúng ta tên là 'settings' (số nhiều)
     */
    protected $table = 'settings';

    /**
     * Báo cho Laravel biết khóa chính là 'setting_key' (không phải 'id')
     */
    protected $primaryKey = 'setting_key';

    /**
     * Báo cho Laravel biết khóa chính là kiểu string (không phải số)
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Báo cho Laravel biết không có cột created_at/updated_at
     */
    public $timestamps = false;

    /**
     * Các cột được phép gán (để hàm store() hoạt động)
     */
    protected $fillable = [
        'setting_key',
        'setting_value',
    ];
}