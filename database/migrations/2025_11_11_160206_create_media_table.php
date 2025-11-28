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
		Schema::create('media', function (Blueprint $table) {
			$table->id('media_id');

			// Khóa ngoại tới bảng Users
			$table->foreignId('uploader_id')->constrained('users', 'user_id');

			$table->string('file_name', 255);
			$table->string('file_path', 500);
			$table->string('file_type', 50)->nullable();
			$table->integer('file_size')->nullable();
			$table->string('alt_text', 255)->nullable();
			$table->text('caption')->nullable();
			
			// Giống SQL: DEFAULT CURRENT_TIMESTAMP
			$table->timestamp('uploaded_at')->useCurrent();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
