<?php

namespace Database\Seeders;

use App\Models\Crew;
use App\Models\Package;
use App\Models\Portofolio;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (GANTI password setelah login pertama)
        User::updateOrCreate(
            ['email' => 'admin@tasharastudio.test'],
            ['name' => 'Admin Tashara Studio', 'phone' => '081234567890', 'password' => 'admin12345', 'role' => 'admin']
        );

        // Paket (harga contoh, bisa diubah dari menu Admin > Paket)
        $packages = [
            ['Foto Basic', 'foto', 'Sesi foto singkat untuk personal / produk.', "1 fotografer\n20 foto teredit\nSoftfile via Google Drive", 750000, 2],
            ['Foto Event', 'foto', 'Dokumentasi foto acara.', "1 fotografer\n50 foto teredit\nSoftfile via Google Drive", 1500000, 4],
            ['Video Cinematic', 'video', 'Video sinematik highlight.', "1 videografer\nVideo highlight 1-2 menit\nColor grading", 2000000, 3],
            ['Combo Foto + Video', 'foto_video', 'Paket lengkap foto dan video.', "1 fotografer + 1 videografer\n50 foto teredit\nVideo highlight 2 menit\nSoftfile via Google Drive", 3200000, 4],
        ];
        foreach ($packages as [$name, $type, $desc, $features, $price, $hours]) {
            Package::updateOrCreate(['name' => $name], [
                'type' => $type, 'description' => $desc, 'features' => $features,
                'price' => $price, 'duration_hours' => $hours, 'is_active' => true,
            ]);
        }

        // Crew
        $crews = [
            ['Dhani Pratama', 'fotografer', 'Portrait & Event', 'Fotografer Tashara Studio.', null],
            ['Shafwan Fadhiil Ilham', 'videografer', 'Cinematic & Event', 'Videografer Tashara Studio.', null],
            ['Fotografer Contoh', 'fotografer', 'Produk & Wisuda', 'Data contoh, silakan edit/hapus.', null],
            ['Videografer Contoh', 'videografer', 'Wedding & Dokumenter', 'Data contoh, silakan edit/hapus.', null],
        ];
        foreach ($crews as [$name, $role, $spec, $bio, $ig]) {
            Crew::updateOrCreate(['name' => $name], [
                'role' => $role, 'specialty' => $spec, 'bio' => $bio, 'instagram' => $ig, 'is_active' => true,
            ]);
        }

        // Portofolio contoh (tanpa gambar; unggah foto asli dari menu Admin > Portofolio)
        if (Portofolio::count() === 0) {
            foreach ([
                ['Golden Hour Portrait', 'Portrait'], ['Wisuda Kampus', 'Event'], ['Produk Kopi', 'Produk'],
                ['Cinematic Trip', 'Video'], ['Prewedding Outdoor', 'Portrait'], ['Konser Mini', 'Event'],
            ] as [$title, $cat]) {
                Portofolio::create(['title' => $title, 'category' => $cat, 'description' => 'Contoh karya.']);
            }
        }
    }
}
