<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alur gabung Main Bareng: requested -> waitlisted -> payment_submitted -> joined (atau rejected)
        Schema::table('open_play_participants', function (Blueprint $table) {
            $table->string('status', 20)->default('requested')->after('user_id');
            $table->string('proof')->nullable()->after('status'); // foto bukti transfer
            $table->string('note', 255)->nullable()->after('proof');
        });

        Schema::table('bookings', function (Blueprint $table) {
            // Judul dan deskripsi Main Bareng, ditulis sendiri oleh host
            $table->string('open_play_title', 100)->nullable()->after('is_open_play');
            $table->text('open_play_description')->nullable()->after('open_play_title');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('phone'); // foto profil
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('avatar'));
        Schema::table('bookings', fn (Blueprint $table) => $table->dropColumn(['open_play_title', 'open_play_description']));
        Schema::table('open_play_participants', fn (Blueprint $table) => $table->dropColumn(['status', 'proof', 'note']));
    }
};
