<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('client_name');
            $table->string('client_phone');
            $table->foreignId('media_package_id')->constrained()->restrictOnDelete();
            $table->foreignId('photographer_id')->constrained()->restrictOnDelete();
            $table->date('session_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->unsignedBigInteger('total_price');
            $table->unsignedBigInteger('down_payment_amount');
            $table->enum('status', [
                'scheduled',
                'preview_ready',
                'revision',
                'paid_off',
                'cancelled',
            ]);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
