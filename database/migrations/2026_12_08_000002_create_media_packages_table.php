<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_packages', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('package_type', ['wedding', 'product_shoot']);
            $table->unsignedBigInteger('base_price');
            $table->unsignedInteger('duration_hours');
            $table->unsignedInteger('max_revisions');
            $table->unsignedInteger('edited_photo_count');
            $table->json('config_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_packages');
    }
};
