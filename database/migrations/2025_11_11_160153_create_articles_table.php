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
		Schema::create('articles', function (Blueprint $table) {
			$table->id('article_id');
			$table->string('title', 255);
			$table->string('slug', 255)->unique();
			$table->text('excerpt')->nullable();
			$table->longText('content');

			// Khóa ngoại tới bảng Users
			$table->foreignId('author_id')->constrained('users', 'user_id');

			$table->enum('status', ['draft', 'pending_review', 'published', 'archived'])->default('draft');
			$table->enum('visibility', ['public', 'private', 'password_protected'])->default('public');
			$table->string('featured_image_url', 255)->nullable();
			$table->integer('view_count')->default(0);
			$table->boolean('allow_comments')->default(true);
			$table->timestamp('published_at')->nullable();
			
			// Tự tạo created_at và updated_at
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
