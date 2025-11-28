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
		Schema::create('seo_metadata', function (Blueprint $table) {
			$table->id('seo_id');

			// Khóa ngoại 1-1 với Articles
			$table->foreignId('article_id')
				  ->unique() // Đảm bảo là 1-1
				  ->constrained('articles', 'article_id')
				  ->onDelete('cascade');

			$table->string('meta_title', 255)->nullable();
			$table->string('meta_description', 500)->nullable();
			$table->string('meta_keywords', 255)->nullable();
			$table->string('og_title', 255)->nullable();
			$table->string('og_description', 500)->nullable();
			$table->string('og_image_url', 255)->nullable();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};
