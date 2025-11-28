<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    // Xóa dữ liệu cũ
    DB::table('roles')->truncate();

    DB::table('roles')->insert([
        ['role_id' => 1, 'role_name' => 'Admin', 'description' => 'Quản trị viên'],
        ['role_id' => 2, 'role_name' => 'Biên tập viên', 'description' => 'Người duyệt bài'],
        ['role_id' => 3, 'role_name' => 'Tác giả', 'description' => 'Người viết bài'],
        ['role_id' => 4, 'role_name' => 'Độc giả', 'description' => 'Người dùng đã đăng ký'],
    ]);

    // Bật lại kiểm tra
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
