<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_public_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->boolean('can_comment')->default(true);
            $table->boolean('can_post_ads')->default(true);
            $table->boolean('can_post_services')->default(false);
            $table->boolean('can_submit_news')->default(false);
            $table->boolean('can_edit_own_ads')->default(true);
            $table->boolean('can_edit_own_services')->default(false);
            $table->boolean('can_skip_moderation')->default(false);
            $table->timestamps();
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_public_permissions');
    }
};
