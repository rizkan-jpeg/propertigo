<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use App\Models\Viewing;
use Illuminate\Database\Seeder;

/** Fictional agency listings across six cities, with buyers, favorites and viewing requests. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(23);
        $ext = ['1613977257363-707ba9348227', '1513584684374-8bab748fbf90', '1580587771525-78b9dba3b914', '1600596542815-ffad4c1539a9', '1512917774080-9991f1c4c750', '1628744448840-55bdb2497bd4', '1523217582562-09d0def993a6', '1706808849777-96e0d7be3bb7', '1757524492552-d47a66a2b63e'];
        $int = ['1522708323590-d24dbb6b0267', '1502672260266-1c1ef2d93688', '1560448204-e02f11c3d0e2', '1493809842364-78817add7ffb', '1484154218962-a197022b5858', '1583847268964-b28dc8f51f92'];
        $p = fn ($e, $a, $b) => [$ext[$e], $int[$a], $int[$b]];
        $ip = fn ($a, $b, $c) => [$int[$a], $int[$b], $int[$c]];

        // title, purpose, type, city, district, price, LT, LB, KT, KM, cert, photos, status, featured, days ago, views
        $rows = [
            ['Rumah modern tropis dengan kolam', 'sale', 'rumah', 'Tangerang', 'BSD City', 4_850_000_000, 240, 310, 4, 4, 'SHM', $p(3, 2, 0), 'available', true, 3, 412],
            ['Rumah dua lantai dekat stasiun', 'sale', 'rumah', 'Jakarta Selatan', 'Jagakarsa', 2_450_000_000, 120, 160, 3, 3, 'SHM', $p(1, 1, 4), 'available', true, 6, 356],
            ['Townhouse minimalis cluster asri', 'sale', 'rumah', 'Bandung', 'Dago Atas', 1_890_000_000, 105, 140, 3, 2, 'SHM', $p(0, 3, 5), 'available', false, 9, 221],
            ['Villa kayu menghadap sawah', 'sale', 'rumah', 'Bali', 'Ubud', 6_200_000_000, 500, 280, 3, 3, 'SHM', $p(4, 0, 2), 'available', true, 2, 498],
            ['Rumah keluarga halaman luas', 'sale', 'rumah', 'Surabaya', 'Citraland', 3_150_000_000, 200, 220, 4, 3, 'SHM', $p(2, 4, 1), 'reserved', false, 14, 289],
            ['Rumah joglo modern dekat kampus', 'sale', 'rumah', 'Yogyakarta', 'Sleman', 1_350_000_000, 150, 110, 3, 2, 'SHM', $p(6, 5, 3), 'available', false, 11, 174],
            ['Apartemen 2BR view kota', 'sale', 'apartemen', 'Jakarta Selatan', 'Kuningan', 1_750_000_000, null, 72, 2, 1, 'Strata title', $ip(0, 2, 4), 'available', false, 5, 247],
            ['Studio furnished dekat MRT', 'rent', 'apartemen', 'Jakarta Pusat', 'Bendungan Hilir', 6_500_000, null, 28, 1, 1, 'Strata title', $ip(1, 3, 0), 'available', true, 1, 301],
            ['Apartemen 3BR keluarga', 'rent', 'apartemen', 'Surabaya', 'Pakuwon', 14_000_000, null, 110, 3, 2, 'Strata title', $ip(5, 2, 1), 'available', false, 8, 132],
            ['Rumah sewa siap huni', 'rent', 'rumah', 'Bandung', 'Setiabudi', 9_500_000, 160, 130, 3, 2, 'SHM', $p(7, 4, 3), 'available', false, 4, 156],
            ['Ruko 3 lantai jalan utama', 'sale', 'ruko', 'Tangerang', 'Gading Serpong', 3_600_000_000, 90, 240, 0, 3, 'HGB', $p(8, 2, 5), 'available', false, 12, 98],
            ['Ruko sewa area kuliner', 'rent', 'ruko', 'Yogyakarta', 'Seturan', 7_500_000, 75, 150, 0, 2, 'HGB', $p(5, 0, 3), 'available', false, 7, 87],
            ['Kavling siap bangun dekat tol', 'sale', 'tanah', 'Bandung', 'Lembang', 850_000_000, 300, null, 0, 0, 'SHM', $p(5, 0, 1), 'available', false, 10, 64],
            ['Villa tepi tebing (sudah terjual)', 'sale', 'rumah', 'Bali', 'Uluwatu', 8_900_000_000, 600, 350, 4, 5, 'SHM', $p(4, 3, 4), 'closed', false, 40, 520],
            ['Rumah sudut (draf, menunggu foto)', 'sale', 'rumah', 'Jakarta Selatan', 'Cilandak', 3_300_000_000, 180, 200, 4, 3, 'SHM', $p(1, 2, 3), 'draft', false, 0, 0],
        ];
        $desc = "Lingkungan tenang dengan akses mudah ke sekolah, rumah sakit, dan pusat belanja. Bangunan terawat, sirkulasi udara baik, dan cahaya alami di hampir setiap ruangan.\n\nCocok untuk keluarga yang ingin pindah dalam waktu dekat. Dokumen lengkap dan siap diperiksa saat survei. Harga masih bisa dibicarakan untuk pembeli serius.";

        $listings = collect($rows)->map(fn ($r) => Listing::create([
            'title' => $r[0], 'purpose' => $r[1], 'type' => $r[2], 'city' => $r[3], 'district' => $r[4], 'price' => $r[5], 'land_area' => $r[6], 'building_area' => $r[7],
            'bedrooms' => $r[8], 'bathrooms' => $r[9], 'certificate' => $r[10], 'photos' => $r[11], 'status' => $r[12], 'featured' => $r[13], 'description' => $desc, 'created_at' => now()->subDays($r[14]),
        ])->forceFill(['views' => $r[15]]))->each->saveQuietly();

        $demo = User::firstWhere('email', 'user@demo.test');
        $demo->update(['name' => 'Nadia Prameswari']);
        $buyers = collect(['Fajar Nugroho', 'Sinta Maharani', 'Yoga Pratama', 'Dewi Lestari', 'Rangga Wijaya', 'Maya Anggraini'])
            ->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user']));

        $public = $listings->whereIn('status', ['available', 'reserved'])->values();
        $demo->favorites()->attach($public->whereIn('title', ['Rumah modern tropis dengan kolam', 'Townhouse minimalis cluster asri', 'Villa kayu menghadap sawah', 'Rumah joglo modern dekat kampus'])->pluck('id'));
        $buyers->each(fn ($b) => $b->favorites()->attach($public->random(mt_rand(2, 4))->pluck('id')));

        $workday = function (int $offset) {
            $d = today()->addDays($offset);

            return $d->isSunday() ? $d->addDay() : $d;
        };
        $add = function ($user, $title, $offset, $time, $status, $note = null, $agent = null) use ($listings, $workday) {
            Viewing::create(['listing_id' => $listings->firstWhere('title', $title)->id, 'user_id' => $user->id, 'date' => $workday($offset), 'time' => $time, 'phone' => '0812'.mt_rand(10000000, 99999999), 'note' => $note, 'status' => $status, 'agent_note' => $agent, 'created_at' => now()->subDays(max(1, 3 - $offset))]);
        };
        $add($demo, 'Rumah modern tropis dengan kolam', 2, '10:30', 'confirmed', 'Datang berdua dengan suami.', 'Bertemu di gerbang cluster, agen Rio.');
        $add($demo, 'Townhouse minimalis cluster asri', 5, '14:30', 'pending', 'Ingin cek tekanan air.');
        $add($demo, 'Rumah keluarga halaman luas', -9, '13:00', 'done', null, 'Pemilik terbuka untuk nego 5%.');
        $add($demo, 'Apartemen 2BR view kota', -4, '16:00', 'cancelled');

        $plan = [[1, '09:00', 'confirmed'], [1, '13:00', 'pending'], [2, '14:30', 'confirmed'], [3, '10:30', 'pending'], [3, '16:00', 'confirmed'], [4, '09:00', 'pending'], [6, '13:00', 'confirmed'], [-2, '10:30', 'done'], [-3, '14:30', 'done'], [-6, '09:00', 'done']];
        foreach ($plan as $i => [$off, $time, $st]) {
            $l = $public[($i * 3 + 1) % $public->count()];
            if ($l->status !== 'available' && $off > 0) {
                $l = $public[0];
            }
            $add($buyers[$i % $buyers->count()], $l->title, $off, $time, $st, $i % 3 === 0 ? 'Mohon info parkir untuk mobil.' : null, $st === 'done' ? 'Calon pembeli minta waktu diskusi keluarga.' : null);
        }
    }
}
