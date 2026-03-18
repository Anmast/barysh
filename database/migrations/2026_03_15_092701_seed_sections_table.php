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
    DB::table('sections')->insert([
        [
            'name'        => 'Новости',
            'slug'        => 'news',
            'h1'          => 'Новости города Барыш',
            'slogan'      => 'Актуальные новости города Барыш',
            'icon'        => '📰',
            'url'         => '/news',
            'in_menu'     => true,
            'is_active'   => true,
            'sort_order'  => 1,
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Объявления',
            'slug'        => 'ads',
            'h1'          => 'Объявления Барыша',
            'slogan'      => 'Куплю, продам, сниму — объявления жителей Барыша',
            'icon'        => '📌',
            'url'         => '/ads',
            'in_menu'     => true,
            'is_active'   => true,
            'sort_order'  => 2,
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Места',
            'slug'        => 'places',
            'h1'          => 'Места Барыша',
            'slogan'      => 'Кафе, магазины, больницы и другие места города на одной карте',
            'icon'        => '🗺️',
            'url'         => '/places',
            'in_menu'     => true,
            'is_active'   => true,
            'sort_order'  => 3,
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Услуги',
            'slug'        => 'services',
            'h1'          => 'Услуги города Барыш',
            'slogan'      => 'IT, юридические, бухгалтерские, ремонт и другие услуги Барыша',
            'icon'        => '🔧',
            'url'         => '/services',
            'in_menu'     => true,
            'is_active'   => true,
            'sort_order'  => 4,
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Афиша',
            'slug'        => 'events',
            'h1'          => 'Афиша Барыша',
            'slogan'      => 'Концерты, выставки, праздники и другие мероприятия города',
            'icon'        => '🎭',
            'url'         => '/events',
            'in_menu'     => true,
            'is_active'   => true,
            'sort_order'  => 5,
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
    ]);
}

public function down(): void
{
    DB::table('sections')->truncate();
}
};
