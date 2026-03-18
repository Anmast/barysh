<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Автор — может быть гостем (user_id = null, но тогда есть guest_name)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('guest_name')->nullable();  // для незарегистрированных (пока не используем)

            // Полиморфная связь: к Post, Place, Event, Service
            $table->string('commentable_type');
            $table->unsignedBigInteger('commentable_id');

            // Ответ на комментарий
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->text('body');

            // Модерация
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            // По умолчанию approved — можно переключить на pending если нужна пре-модерация

            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('moderated_by')->nullable();

            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id']);
            $table->index('parent_id');
            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
