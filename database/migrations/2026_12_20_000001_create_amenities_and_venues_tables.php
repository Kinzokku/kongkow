<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamps();
        });

        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('city', 50);
            $table->string('address');
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->time('open_time');
            $table->time('close_time');
            $table->string('status', 10)->default('pending'); // pending | approved | rejected
            $table->timestamps();
        });

        Schema::create('amenity_venue', function (Blueprint $table) {
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('venue_id')->constrained()->cascadeOnDelete();
            $table->primary(['amenity_id', 'venue_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amenity_venue');
        Schema::dropIfExists('venues');
        Schema::dropIfExists('amenities');
    }
};
