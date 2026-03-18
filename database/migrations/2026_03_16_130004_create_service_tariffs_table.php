<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_tariffs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->integer('duration_days');
            $table->decimal('price', 10, 2);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_top')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('service_tariffs')->insert([
            ['name' => 'Стандарт',   'slug' => 'standard', 'duration_days' => 30,  'price' => 0,    'is_featured' => false, 'is_top' => false, 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Стандарт',   'slug' => 'standard', 'duration_days' => 60,  'price' => 0,    'is_featured' => false, 'is_top' => false, 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Выделенное', 'slug' => 'featured',  'duration_days' => 30,  'price' => 300,  'is_featured' => true,  'is_top' => false, 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Выделенное', 'slug' => 'featured',  'duration_days' => 60,  'price' => 500,  'is_featured' => true,  'is_top' => false, 'sort_order' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Топ',        'slug' => 'top',       'duration_days' => 30,  'price' => 700,  'is_featured' => true,  'is_top' => true,  'sort_order' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Топ',        'slug' => 'top',       'duration_days' => 60,  'price' => 1200, 'is_featured' => true,  'is_top' => true,  'sort_order' => 6, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('service_tariffs');
    }
};
