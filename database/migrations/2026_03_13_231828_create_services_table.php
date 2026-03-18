<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('category_id')->nullable();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description');
        $table->string('contact_name');
        $table->string('contact_phone')->nullable();
        $table->string('contact_email')->nullable();
        $table->string('website')->nullable();
        $table->json('images')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('services');
    }
};
