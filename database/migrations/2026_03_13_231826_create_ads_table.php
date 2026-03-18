<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up()
{
    Schema::create('ads', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('category_id')->nullable();
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 12, 2)->nullable();
        $table->string('price_label')->nullable();
        $table->string('contact_name');
        $table->string('contact_phone')->nullable();
        $table->string('contact_email')->nullable();
        $table->json('images')->nullable();
        $table->enum('ad_type', ['sell', 'buy', 'rent', 'service', 'give'])->default('sell');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->text('reject_reason')->nullable();
        $table->unsignedBigInteger('moderated_by')->nullable();
        $table->timestamp('moderated_at')->nullable();
        $table->timestamp('expires_at')->nullable();
        $table->timestamps();

        $table->index('status');
    });
}

    public function down()
    {
        Schema::dropIfExists('ads');
    }
};
