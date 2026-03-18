<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('title');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
            $table->string('og_image')->nullable()->after('seo_keywords');
            $table->string('canonical_url')->nullable()->after('og_image');
        });
    
        Schema::table('places', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('name');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
        });
    
        Schema::table('services', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('title');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
        });
    
        Schema::table('events', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('title');
            $table->text('seo_description')->nullable()->after('seo_title');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['seo_title','seo_description','seo_keywords','og_image','canonical_url']);
        });
        Schema::table('places', function (Blueprint $table) {
            $table->dropColumn(['seo_title','seo_description','seo_keywords']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['seo_title','seo_description','seo_keywords']);
        });
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['seo_title','seo_description']);
        });
    }
};
