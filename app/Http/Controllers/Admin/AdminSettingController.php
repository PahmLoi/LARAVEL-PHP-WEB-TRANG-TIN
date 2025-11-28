<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting; // <-- (QUAN TRỌNG) Thêm dòng 'use' này
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    /**
     * Hiển thị form cấu hình
     */
    public function index()
    {
        /**
         * (ĐÃ SỬA)
         * Lấy TẤT CẢ (all) cài đặt trước,
         * SAU ĐÓ mới pluck() từ bộ sưu tập (Collection).
         * Cách này sẽ không gây lỗi CSDL.
         */
        $settings = Setting::all()->pluck('setting_value', 'setting_key');
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Lưu cấu hình
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:100',
            'site_logo' => 'nullable|url|max:255',
            // Thêm các rule validate khác ở đây
        ]);

        // Lặp qua các key đã validate và lưu vào CSDL
        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['setting_key' => $key], // Điều kiện tìm
                ['setting_value' => $value ?? ''] // Dữ liệu cập nhật/tạo mới
            );
        }

        return redirect()->back()->with('success', 'Đã lưu cấu hình.');
    }
}