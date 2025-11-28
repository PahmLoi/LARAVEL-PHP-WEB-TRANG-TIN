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
		Schema::create('comments', function (Blueprint $table) {
			$table->id('comment_id');

			// Khóa ngoại tới Articles (Xóa theo)
			$table->foreignId('article_id')
				  ->constrained('articles', 'article_id')
				  ->onDelete('cascade');
				  
			// Khóa ngoại tới Users (Set NULL khi xóa User)
			$table->foreignId('user_id')
				  ->nullable()
				  ->constrained('users', 'user_id')
				  ->onDelete('set null');

			$table->string('author_name', 100)->nullable();
			$table->string('author_email', 100)->nullable();
			$table->text('content');
			$table->enum('status', ['pending', 'approved', 'spam', 'rejected'])->default('pending');

			// Khóa ngoại tự tham chiếu (bình luận trả lời)
			$table->unsignedBigInteger('parent_id')->nullable();
			$table->foreign('parent_id')
				  ->references('comment_id')
				  ->on('comments')
				  ->onDelete('cascade');

			// Giống SQL: DEFAULT CURRENT_TIMESTAMP
			$table->timestamp('created_at')->useCurrent();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
