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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Новости
            $table->string('slug')->unique(); // news
            $table->string('h1')->nullable(); // H1 заголовок
            $table->string('slogan')->nullable(); // Короткий текст справа
            $table->text('description')->nullable(); // Описание внизу страницы
            $table->string('icon')->nullable();      // Эмодзи
            $table->string('image')->nullable();     // Фоновое фото
            $table->string('url');                   // /news
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->boolean('in_menu')->default(true);   // Показывать в меню
            $table->boolean('is_active')->default(true); // Активен
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
