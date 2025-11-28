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
		Schema::create('users', function (Blueprint $table) {
			$table->id('user_id');
			$table->string('username', 50)->unique();
			$table->string('email', 100)->unique();
    
			// Đổi tên 'password' thành 'password_hash' như trong SQL
			$table->string('password_hash', 255); 
    
			$table->string('full_name', 100)->nullable();
			$table->text('bio')->nullable();
			$table->string('avatar_url', 255)->nullable();

    // Khóa ngoại tới bảng Roles
			$table->foreignId('role_id')->constrained('roles', 'role_id');

			// Dùng $table->timestamps() để tự tạo created_at và updated_at
			$table->timestamps(); 
    
			$table->enum('status', ['active', 'inactive', 'banned'])->default('active');
    
			// Xóa $table->rememberToken(); nếu bạn không dùng
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
