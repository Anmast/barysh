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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('h1')->nullable()->after('name');
            $table->string('slogan')->nullable()->after('h1');
        });
    }
    
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['h1', 'slogan']);
        });
    }
};
