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
            $table->string('code', 10)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mahjong_table_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedTinyInteger('hours');
            $table->unsignedInteger('total_price');
            // pending_payment | paid | checked_in | completed | cancelled
            $table->string('status', 20)->default('pending_payment');
            $table->boolean('is_open_play')->default(false);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('method', 20); // qris | virtual_account | ewallet
            $table->unsignedInteger('amount');
            $table->string('reference', 30);
            $table->timestamp('paid_at');
            $table->timestamps();
        });

        Schema::create('open_play_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['booking_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('open_play_participants');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
    }
};
