<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('place_id')->nullable();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description');
        $table->string('cover_image')->nullable();
        $table->decimal('price', 10, 2)->nullable();
        $table->timestamp('starts_at');
        $table->timestamp('ends_at')->nullable();
        $table->string('location_text')->nullable();
        $table->enum('status', ['draft', 'published', 'cancelled'])->default('draft');
        $table->timestamps();

        $table->index('starts_at');
    });
}

    public function down()
    {
        Schema::dropIfExists('events');
    }
};
