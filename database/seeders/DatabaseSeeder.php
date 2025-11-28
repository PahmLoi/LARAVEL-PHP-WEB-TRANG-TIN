<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // CHẠY THEO THỨ TỰ ƯU TIÊN
    // 1. Phải có Roles và Categories trước
    $this->call([
        RoleSeeder::class,
        CategorySeeder::class,
    ]);

    // 2. Mới tạo Users (Admin, Tác giả)
    // (UserFactory đã được sửa để gán role_id = 4)
    \App\Models\User::factory(10)->create(); // Tạo 10 Độc giả

    \App\Models\User::factory()->create([
        'full_name' => 'Admin User',
        'username'  => 'admin',
        'email'     => 'admin@example.com',
        'role_id'   => 1, // 1 = Admin (đã tồn tại)
    ]);

    \App\Models\User::factory()->create([
        'full_name' => 'Tác Giả Văn An',
        'username'  => 'author',
        'email'     => 'author@example.com',
        'role_id'   => 3, // 3 = Tác giả (đã tồn tại)
    ]);

    // 3. Cuối cùng mới tạo Articles (vì nó cần user_id và category_id)
    $this->call([
        ArticleSeeder::class,
    ]);
}
}
