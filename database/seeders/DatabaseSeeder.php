<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Fasilitas ----------
        $amenities = collect();
        foreach (['AC', 'Smoking Area', 'Parkir', 'Snack & Minuman', 'Wi-Fi', 'Mesin Kocok Otomatis', 'Ruang VIP'] as $name) {
            $amenities->push(Amenity::create(['name' => $name]));
        }

        // ---------- User (password semua: password) ----------
        User::factory()->admin()->create(['name' => 'Admin Kongkow', 'email' => 'admin@kongkow.test']);
        $mainHost = User::factory()->host()->create(['name' => 'Hendra Wijaya', 'email' => 'host@kongkow.test']);
        $hosts = collect([$mainHost])->merge(User::factory()->host()->count(2)->create());

        $mainPlayer = User::factory()->create(['name' => 'Putri Lestari', 'email' => 'player@kongkow.test']);
        $players = collect([$mainPlayer])->merge(User::factory()->count(9)->create());
        $otherPlayers = $players->where('id', '!=', $mainPlayer->id);

        // ---------- Venue + meja ----------
        // host = urutan host di $hosts (0 = Hendra)
        $venues = [
            ['name' => 'Lucky Tiles Senopati', 'city' => 'Jakarta', 'address' => 'Jl. Senopati No. 21, Kebayoran Baru', 'host' => 0, 'status' => 'approved'],
            ['name' => 'Rumah Kong Kelapa Gading', 'city' => 'Jakarta', 'address' => 'Jl. Boulevard Raya Blok M3, Kelapa Gading', 'host' => 0, 'status' => 'approved'],
            ['name' => 'Dragon House PIK', 'city' => 'Jakarta', 'address' => 'Ruko Golf Island Blok C No. 8, PIK', 'host' => 1, 'status' => 'approved'],
            ['name' => 'Bamboo Club Dago', 'city' => 'Bandung', 'address' => 'Jl. Ir. H. Juanda No. 112, Dago', 'host' => 1, 'status' => 'approved'],
            ['name' => 'Empat Angin Braga', 'city' => 'Bandung', 'address' => 'Jl. Braga No. 45', 'host' => 2, 'status' => 'approved'],
            ['name' => 'Red Dragon Darmo', 'city' => 'Surabaya', 'address' => 'Jl. Raya Darmo No. 77', 'host' => 2, 'status' => 'approved'],
            ['name' => 'Pung Lounge Pakuwon', 'city' => 'Surabaya', 'address' => 'Pakuwon Square AK 2 No. 5', 'host' => 2, 'status' => 'approved'],
            ['name' => 'Lucky Seven Bekasi', 'city' => 'Bekasi', 'address' => 'Jl. Ahmad Yani No. 10, Bekasi Selatan', 'host' => 1, 'status' => 'approved'],
            ['name' => 'Kong Corner Tebet', 'city' => 'Jakarta', 'address' => 'Jl. Tebet Raya No. 9', 'host' => 0, 'status' => 'pending'],
        ];

        foreach ($venues as $i => $data) {
            $venue = Venue::create([
                'host_id' => $hosts[$data['host']]->id,
                'name' => $data['name'],
                'city' => $data['city'],
                'address' => $data['address'],
                'description' => 'Tempat main mahjong yang nyaman dengan meja berkualitas, cocok untuk kumpul bareng teman dan keluarga.',
                'open_time' => '10:00',
                'close_time' => '23:00',
                'photo' => 'images/venues/venue-'.($i + 1).'.jpg',
                'status' => $data['status'],
            ]);
            $venue->amenities()->sync($amenities->random(rand(3, 6))->pluck('id'));

            foreach (range(1, rand(3, 5)) as $n) {
                $vip = $n == 1;
                MahjongTable::create([
                    'venue_id' => $venue->id,
                    'name' => $vip ? 'VIP 1' : 'Meja '.$n,
                    'type' => $vip ? 'vip' : 'regular',
                    'price_per_hour' => $vip ? 90000 : rand(4, 7) * 10000,
                ]);
            }
        }

        // ---------- Booking contoh ----------
        // Slot tetap per hari supaya tidak bentrok: 13-15 dan 18-21
        $slots = [['13:00', '15:00'], ['18:00', '21:00']];
        $counter = 0;

        $tables = MahjongTable::whereHas('venue', fn ($q) => $q->approved())->get();
        foreach ($tables as $table) {
            foreach (range(-3, 6) as $dayOffset) {
                foreach ($slots as $slot) {
                    if (rand(1, 100) > 45) {
                        continue; // tidak semua slot terisi
                    }
                    $start = $slot[0];
                    $end = $slot[1];
                    $counter++;
                    $date = today()->addDays($dayOffset);
                    $hours = (int) $end - (int) $start;

                    // Status menyesuaikan tanggal
                    if ($dayOffset < 0) {
                        $status = $counter % 5 === 0 ? 'cancelled' : 'completed';
                    } elseif ($dayOffset === 0) {
                        $status = $start === '13:00' ? 'checked_in' : 'paid';
                    } else {
                        $status = ['paid', 'paid', 'pending_payment', 'cancelled'][$counter % 4];
                    }

                    $booking = Booking::create([
                        'code' => Booking::generateCode(),
                        'user_id' => $otherPlayers->random()->id, // akun demo Putri tidak ikut, bookingnya dibuat terpisah di bawah
                        'mahjong_table_id' => $table->id,
                        'date' => $date,
                        'start_time' => $start,
                        'end_time' => $end,
                        'hours' => $hours,
                        'total_price' => $hours * $table->price_per_hour,
                        'status' => $status,
                    ]);

                    if (in_array($status, ['paid', 'checked_in', 'completed'])) {
                        $booking->payment()->create([
                            'method' => collect(['qris', 'virtual_account', 'ewallet'])->random(),
                            'amount' => $booking->total_price,
                            'reference' => 'PAY-'.strtoupper(Str::random(10)),
                            'paid_at' => $date->copy()->subDay(),
                        ]);
                    }
                }
            }
        }

        // ---------- Main Bareng ----------
        // Judul & deskripsi ditulis bebas oleh host, jadi formatnya beda-beda
        $titles = ['FUN MABAR INTERMEDIATE', 'MAHJONG SANTAI MALAM MINGGU', 'NEWBIE FRIENDLY - BELAJAR BARENG', 'MABAR HK RULES 4 RONDE', 'KUMPUL MAHJONG AFTER OFFICE', 'ALL LEVEL, YANG PENTING SERU'];
        $descriptions = [
            "🀄 FUN MABAR INTERMEDIATE 🀄\n⚠️ Level: intermediate, sudah hafal aturan dasar dan bisa hitung fan sendiri\n🎯 Aturan Hong Kong, 4 ronde (East, South, West, North)\n🚭 NO SMOKING di meja, smoking area ada di luar\n🙅 NO TOXIC! Menang kalah tetap ketawa\n\n📍 Meja sudah dibooking lewat Kongkow\n🕒 Datang 15 menit sebelum mulai ya, biar bisa kenalan dulu\n💰 Patungan dibagi rata 4 orang\n\n🔓 Cara amankan kursi:\n1. Request to join\n2. Tunggu konfirmasi waitlist dari aku\n3. Transfer ke BCA 1234567890 a/n host\n4. Upload bukti transfer di halaman ini\n\n🎯 First paid, first served\n🔥 NO REFUND, tapi boleh cari pengganti kalau berhalangan\n\nSampai ketemu di meja! 🀅",
            "Halo semua! Mabar santai malam minggu buat yang mau refreshing habis kerja seminggu 😄\n\nSiapa aja boleh ikut, pemula juga oke, nanti diajarin pelan-pelan. Yang penting sopan dan bisa diajak ketawa.\n\nInfo penting:\n- Mesin kocok otomatis, jadi nggak capek ngocok manual\n- Snack & minuman bisa pesan di kasir venue, bayar sendiri\n- Main kurang lebih 3 jam, kalau seru bisa lanjut (extend bayar bareng)\n\nPembayaran:\nSetelah aku masukin ke waitlist, transfer bagianmu ke GoPay 0812-3456-7890 lalu upload bukti di sini. Kursi baru aman setelah aku terima.\n\nKalau ada pertanyaan, chat aja lewat tombol WhatsApp ya!",
            "NEWBIE FRIENDLY - BELAJAR MAHJONG DARI NOL 🀇🀈🀉\n\nBuat kamu yang penasaran tapi belum pernah main sama sekali. Aku (dan 1 teman yang sudah jago) bakal ngajarin dari awal:\n1. Kenalan sama jenis ubin: bambu, karakter, bulatan, angin, naga\n2. Cara susun dan bikin kombinasi (pung, kong, chow)\n3. Kapan bisa bilang MAHJONG!\n4. Latihan 2 ronde santai, lalu main beneran\n\nTidak perlu bawa apa-apa. Cukup datang dan semangat belajar.\nBayar setelah di-waitlist ya, nomor rekening aku kirim lewat WhatsApp.\n\nCatatan: sesi ini khusus pemula, yang sudah jago boleh ikut tapi jangan terlalu serius ya 🙏",
            "MABAR HK RULES - 4 RONDE PENUH\n\nLevel: advanced. Wajib sudah paham hitungan fan dan scoring Hong Kong.\nMinimal 3 fan untuk menang. Pakai chip, nanti ditukar di akhir (just for fun, bukan judi).\n\nAturan meja:\n- Datang tepat waktu, telat lebih dari 15 menit kursi bisa diganti waitlist berikutnya\n- No smoking, no HP di meja saat main\n- Sengketa aturan diputuskan host\n\nPembayaran: transfer ke BCA 1234567890 setelah konfirmasi waitlist, upload bukti di sini.\nNo refund/reschedule, tapi silakan cari pengganti sendiri.",
            "Kumpul mahjong after office! 🏢➡️🀄\n\nCocok buat yang pulang kerja mau langsung main tanpa ribet cari teman. Kita main 2-3 jam aja, nggak sampai larut.\n\nVibes: santai, ngobrol, sambil makan. Level bebas.\nVenue dekat stasiun, gampang dijangkau.\n\nYang perlu kamu lakukan:\n✅ Request to join\n✅ Tunggu aku masukin ke waitlist\n✅ Transfer patungan, upload bukti\n✅ Datang & main!\n\nSee you! 👋",
        ];
        $statusMix = [['joined'], ['joined', 'payment_submitted'], ['requested'], ['waitlisted', 'requested'], [], ['joined', 'joined', 'requested']];

        // 8 booking mendatang milik pemain lain dibuka untuk umum, dengan peserta di berbagai status
        $openBookings = Booking::where('status', 'paid')->where('user_id', '!=', $mainPlayer->id)
            ->whereDate('date', '>', today())->inRandomOrder()->take(8)->get();

        foreach ($openBookings as $i => $booking) {
            $booking->update([
                'is_open_play' => true,
                'open_play_title' => $titles[$i % count($titles)],
                'open_play_description' => $descriptions[$i % count($descriptions)],
            ]);

            // peserta diambil acak dari pemain lain (bukan pemilik booking)
            $others = $otherPlayers->where('id', '!=', $booking->user_id)->shuffle()->values();
            foreach ($statusMix[$i % count($statusMix)] as $j => $status) {
                $note = $status == 'payment_submitted' ? 'Sudah transfer via BCA' : null;
                $booking->participants()->attach($others[$j]->id, ['status' => $status, 'note' => $note]);
            }
        }

        // Open play milik akun demo player@, sudah ada permintaan masuk (untuk demo sisi host)
        $table = MahjongTable::whereHas('venue', fn ($q) => $q->approved())->first();
        $myOpenPlay = Booking::create([
            'code' => Booking::generateCode(),
            'user_id' => $mainPlayer->id,
            'mahjong_table_id' => $table->id,
            'date' => today()->addDays(2),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'hours' => 2,
            'total_price' => 2 * $table->price_per_hour,
            'status' => 'paid',
            'is_open_play' => true,
            'open_play_title' => 'MABAR PAGI NEWBIE',
            'open_play_description' => "Main pagi santai, cocok buat yang baru belajar.\nPatungan transfer ke BCA 1234567890 a/n Putri Lestari, lalu upload bukti di sini.",
        ]);
        $myOpenPlay->payment()->create(['method' => 'qris', 'amount' => $myOpenPlay->total_price, 'reference' => 'PAY-'.strtoupper(Str::random(10)), 'paid_at' => now()]);
        $others = $otherPlayers->values();
        $myOpenPlay->participants()->attach([
            $others[0]->id => ['status' => 'joined', 'note' => null],
            $others[1]->id => ['status' => 'payment_submitted', 'note' => 'Sudah transfer ya kak'],
            $others[2]->id => ['status' => 'requested', 'note' => null],
        ]);

        // Akun demo player@ juga ikut Main Bareng orang lain: 1 sudah diterima, 1 masih waitlist
        $othersOpen = Booking::where('is_open_play', true)->where('user_id', '!=', $mainPlayer->id)->take(2)->get();
        foreach ($othersOpen as $i => $booking) {
            $booking->participants()->attach($mainPlayer->id, ['status' => $i == 0 ? 'joined' : 'waitlisted']);
        }

        // ---------- Ulasan untuk sebagian booking yang sudah selesai ----------
        $comments = ['Mejanya bersih dan nyaman.', 'Tempatnya adem, staf ramah!', 'Mesin kocoknya lancar, recommended.', 'Agak ramai di malam minggu, tapi oke.', 'Snack-nya enak, bakal balik lagi.', null];
        foreach (Booking::with('table')->where('status', 'completed')->get() as $booking) {
            if (rand(1, 100) > 70) {
                continue; // tidak semua orang menulis ulasan
            }
            $booking->review()->create([
                'user_id' => $booking->user_id,
                'venue_id' => $booking->table->venue_id,
                'rating' => rand(3, 5),
                'comment' => $comments[array_rand($comments)],
                'created_at' => Carbon::parse($booking->date->toDateString().' '.$booking->end_time), // ditulis setelah selesai main
            ]);
        }

        // ---------- Booking lain milik akun demo Putri (cukup 2, plus 1 meet Main Bareng di atas) ----------
        $venue2Table = MahjongTable::whereHas('venue', fn ($q) => $q->approved())->where('venue_id', '!=', $table->venue_id)->first();

        // 1. Belum dibayar, untuk demo bayar / batal
        Booking::create([
            'code' => Booking::generateCode(),
            'user_id' => $mainPlayer->id,
            'mahjong_table_id' => $venue2Table->id,
            'date' => today()->addDays(4),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'hours' => 2,
            'total_price' => 2 * $venue2Table->price_per_hour,
            'status' => 'pending_payment',
        ]);

        // 2. Sudah selesai main + ulasannya, untuk demo riwayat
        $done = Booking::create([
            'code' => Booking::generateCode(),
            'user_id' => $mainPlayer->id,
            'mahjong_table_id' => $venue2Table->id,
            'date' => today()->subDays(2),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'hours' => 2,
            'total_price' => 2 * $venue2Table->price_per_hour,
            'status' => 'completed',
        ]);
        $done->payment()->create(['method' => 'qris', 'amount' => $done->total_price, 'reference' => 'PAY-'.strtoupper(Str::random(10)), 'paid_at' => today()->subDays(3)]);
        $done->review()->create([
            'user_id' => $mainPlayer->id,
            'venue_id' => $venue2Table->venue_id,
            'rating' => 5,
            'comment' => 'Mejanya bersih, mesin kocoknya lancar. Pasti balik lagi!',
            'created_at' => today()->subDays(2)->setTime(12, 30),
        ]);
    }
}
