<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Реакции на комментарии (лайки/дизлайки)
        Schema::create('comment_reactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('comment_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['like', 'dislike']);
            $table->timestamps();
            $table->unique(['comment_id', 'user_id']); // один голос на комментарий
            $table->index('comment_id');
        });

        // Блокировки пользователей
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('banned_until')->nullable()->after('admin_access');
            $table->string('ban_reason')->nullable()->after('banned_until');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_reactions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['banned_until', 'ban_reason']);
        });
    }
};
