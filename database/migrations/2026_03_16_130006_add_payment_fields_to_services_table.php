<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->enum('status', [
                'draft', 'pending', 'approved_unpaid',
                'published', 'rejected', 'expired',
            ])->default('draft')->after('is_active');

            $table->unsignedBigInteger('tariff_id')->nullable()->after('status');
            $table->timestamp('published_at')->nullable()->after('tariff_id');
            $table->timestamp('expires_at')->nullable()->after('published_at');
            $table->text('reject_reason')->nullable()->after('expires_at');
            $table->unsignedBigInteger('moderated_by')->nullable()->after('reject_reason');
            $table->timestamp('moderated_at')->nullable()->after('moderated_by');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'status', 'tariff_id', 'published_at',
                'expires_at', 'reject_reason', 'moderated_by', 'moderated_at',
            ]);
        });
    }
};
