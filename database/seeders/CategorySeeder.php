<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::table('categories')->truncate();

    DB::table('categories')->insert([
        ['category_id' => 1, 'name' => 'Thế giới', 'slug' => 'the-gioi', 'parent_id' => null],
        ['category_id' => 2, 'name' => 'Thời sự', 'slug' => 'thoi-su', 'parent_id' => null],
        ['category_id' => 3, 'name' => 'Công nghệ', 'slug' => 'cong-nghe', 'parent_id' => null],
        ['category_id' => 4, 'name' => 'Thể thao', 'slug' => 'the-thao', 'parent_id' => null],
        ['category_id' => 5, 'name' => 'Châu Á', 'slug' => 'chau-a', 'parent_id' => 1],
    ]);

    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
