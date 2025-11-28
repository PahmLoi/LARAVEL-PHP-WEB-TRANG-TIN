<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
		// ... bên trong `public function up(): void`
		Schema::create('categories', function (Blueprint $table) {
			$table->id('category_id');
			$table->string('name', 100);
			$table->string('slug', 100)->unique();
			$table->text('description')->nullable();

		// Khóa ngoại tự tham chiếu (cha-con)
		// Cần dùng kiểu dữ liệu rõ ràng thay vì foreignId() để tránh lỗi
			$table->unsignedBigInteger('parent_id')->nullable();
			$table->foreign('parent_id') ->references('category_id')->on('categories')->onDelete('set null');
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
