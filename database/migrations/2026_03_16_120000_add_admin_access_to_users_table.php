<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Явное разрешение на вход в админку для роли 'user'
            // Для staff-ролей (admin/editor/moderator) это поле игнорируется —
            // они всегда имеют доступ согласно своей роли
            $table->boolean('admin_access')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('admin_access');
        });
    }
};
