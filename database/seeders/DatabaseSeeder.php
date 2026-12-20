<?php

namespace Database\Seeders;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Data contoh untuk demo. Semua akun memakai password "password".
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $rusdi = User::factory()->create(['name' => 'Rusdi Imoets', 'email' => 'rusdi@example.com']);
        $satoriya = User::factory()->create(['name' => 'Satoriya Kobayashi', 'email' => 'satoriya@example.com']);

        // Foto contoh disalin ke storage/app/public/reports supaya bisa diakses lewat /storage.
        $photos = [];
        foreach (['kebakaran', 'asap'] as $name) {
            $photos[$name] = "reports/sample-{$name}.png";
            Storage::disk('public')->put($photos[$name], file_get_contents(__DIR__."/samples/{$name}.png"));
        }

        $samples = [
            [$satoriya, ReportCategory::Smoke, ReportStatus::Verified, 'asap', now()->subMinutes(5),
                'Asap tebal menutupi jalan, jarak pandang di bawah 100 m',
                'Asap tebal dari arah lahan gambut menutupi jalan utama sejak pagi. Kendaraan harus menyalakan lampu.',
                'Bagugus - Bukit Batu, Muroi Raya, Kec. Mantangai, Kabupaten Kapuas, Kalimantan Tengah 73553',
                'Kapuas', 'Kalimantan Tengah', -1.8095, 114.2873],
            [$rusdi, ReportCategory::Fire, ReportStatus::Handled, 'kebakaran', now()->subHours(2),
                'Api terlihat di lahan gambut dekat Jl. Tjilik Riwut KM 12',
                'Terlihat asap tebal dan api di sisi timur jalan, sekitar 200 meter dari pemukiman warga.',
                'Jl. Tjilik Riwut KM 12, Palangka Raya, Kalimantan Tengah',
                'Palangka Raya', 'Kalimantan Tengah', -2.1460, 113.8420],
            [$rusdi, ReportCategory::Fire, ReportStatus::Finished, 'kebakaran', now()->subDays(1),
                'Kebakaran semak di pinggir kebun sawit',
                'Api sudah dipadamkan oleh warga bersama petugas Manggala Agni. Lahan terbakar kurang lebih 1 hektare.',
                'Desa Kalampangan, Kec. Sabangau, Palangka Raya, Kalimantan Tengah',
                'Palangka Raya', 'Kalimantan Tengah', -2.2870, 114.0050],
            [$satoriya, ReportCategory::Smoke, ReportStatus::Verifying, 'asap', now()->subDays(2),
                'Titik asap muncul di belakang permukiman',
                'Asap putih keluar dari arah hutan di belakang permukiman. Belum terlihat api dari jarak aman.',
                'Kec. Sungai Raya, Kabupaten Kubu Raya, Kalimantan Barat',
                'Kubu Raya', 'Kalimantan Barat', -0.0940, 109.3880],
        ];

        foreach ($samples as [$user, $category, $status, $photo, $time, $title, $description, $address, $city, $province, $lat, $lng]) {
            $report = $user->reports()->create([
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'address' => $address,
                'city' => $city,
                'province' => $province,
                'latitude' => $lat,
                'longitude' => $lng,
            ]);

            // status dan waktu sengaja tidak fillable: hanya diatur sistem, bukan dari form.
            $report->forceFill(['status' => $status, 'created_at' => $time, 'updated_at' => $time])->save();
            $report->photos()->create(['path' => $photos[$photo]]);
        }
    }
}
