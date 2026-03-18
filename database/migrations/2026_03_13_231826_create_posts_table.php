<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('category_id')->nullable();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('excerpt')->nullable();
        $table->longText('body');
        $table->string('cover_image')->nullable();
        $table->boolean('is_featured')->default(false);
        $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
        $table->timestamp('published_at')->nullable();
        $table->unsignedInteger('views')->default(0);
        $table->timestamps();

        $table->index(['status', 'published_at']);
    });
}

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
