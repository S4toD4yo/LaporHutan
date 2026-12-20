<?php

namespace Database\Seeders;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Data contoh untuk demo (sebagian diambil dari LaporanDummy buatan Calvin).
     * Semua akun memakai password "password".
     *
     * Catatan: WithoutModelEvents sengaja tidak dipakai, karena kode laporan
     * (LH-ddmmyy-nnn) dibuat lewat event "creating" di model Report.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);

        $users = collect(['Rusdi Imoets', 'Satoriya Kobayashi', 'Budi Santoso', 'Dewi Lestari', 'Agus Pratama'])
            ->mapWithKeys(fn (string $name) => [
                $name => User::factory()->create([
                    'name' => $name,
                    'email' => strtolower(explode(' ', $name)[0]).'@example.com',
                ]),
            ]);

        // Foto contoh disalin ke storage/app/public/reports supaya bisa diakses lewat /storage.
        $photos = [];
        foreach (['kebakaran', 'asap'] as $name) {
            $photos[$name] = "reports/sample-{$name}.png";
            Storage::disk('public')->put($photos[$name], file_get_contents(__DIR__."/samples/{$name}.png"));
        }

        // [pelapor, kategori, status, foto, dibuat, judul, deskripsi, alamat, kota, provinsi, lat, lng]
        $samples = [
            ['Satoriya Kobayashi', ReportCategory::Smoke, ReportStatus::Verified, 'asap', now()->subMinutes(5),
                'Asap tebal menutupi jalan, jarak pandang di bawah 100 m',
                'Terlihat asap tebal dan api di sisi timur jalan, sekitar 200 meter dari pemukiman warga.',
                'Bagugus - Bukit Batu, Muroi Raya, Kec. Mantangai, Kabupaten Kapuas, Kalimantan Tengah 73553',
                'Kapuas', 'Kalimantan Tengah', -1.8095, 114.2873],
            ['Rusdi Imoets', ReportCategory::Fire, ReportStatus::Handled, 'kebakaran', now()->subHours(2),
                'Api terlihat di lahan gambut dekat Jl. Tjilik Riwut KM 12',
                'Api menyebar di lahan gambut, asap mulai menutupi jalan.',
                'Jl. Tjilik Riwut KM 12, Palangka Raya, Kalimantan Tengah',
                'Palangka Raya', 'Kalimantan Tengah', -2.1936, 113.9296],
            ['Budi Santoso', ReportCategory::Lumber, ReportStatus::Verified, null, now()->subDay(),
                'Truk pengangkut kayu gelondongan keluar dari kawasan lindung',
                'Beberapa truk terlihat keluar dari jalur tanpa izin pada malam hari.',
                'Jalan Poros Katingan, Kabupaten Katingan, Kalimantan Tengah',
                'Katingan', 'Kalimantan Tengah', -1.8667, 113.4167],
            ['Dewi Lestari', ReportCategory::Hunting, ReportStatus::Verifying, null, now()->subDay()->subHours(6),
                'Jerat satwa ditemukan di jalur patroli warga',
                'Ditemukan beberapa jerat kawat di jalur yang biasa dilewati satwa.',
                'Desa Pembuang Hulu, Kabupaten Seruyan, Kalimantan Tengah',
                'Seruyan', 'Kalimantan Tengah', -2.5333, 112.9667],
            ['Agus Pratama', ReportCategory::Littering, ReportStatus::Handled, null, now()->subDays(2),
                'Limbah cair berwarna pekat mengalir ke anak sungai',
                'Limbah diduga dari pabrik di hulu, air sungai berubah warna dan berbau.',
                'Desa Jenamas, Kabupaten Barito Selatan, Kalimantan Tengah',
                'Barito Selatan', 'Kalimantan Tengah', -1.8, 114.8],
            ['Rusdi Imoets', ReportCategory::Fire, ReportStatus::Finished, 'kebakaran', now()->subDays(3),
                'Kebakaran semak di pinggir kebun sawit',
                'Api sudah dipadamkan oleh warga bersama petugas Manggala Agni. Lahan terbakar kurang lebih 1 hektare.',
                'Desa Kalampangan, Kec. Sabangau, Palangka Raya, Kalimantan Tengah',
                'Palangka Raya', 'Kalimantan Tengah', -2.2870, 114.0050],
            ['Satoriya Kobayashi', ReportCategory::Smoke, ReportStatus::Hoax, 'asap', now()->subDays(4),
                'Asap dari pembakaran sampah rumah tangga',
                'Setelah dicek petugas, asap berasal dari pembakaran sampah di halaman rumah warga.',
                'Kec. Sungai Raya, Kabupaten Kubu Raya, Kalimantan Barat',
                'Kubu Raya', 'Kalimantan Barat', -0.0940, 109.3880],
        ];

        // Catatan petugas per status, dipakai di "Perkembangan Laporan".
        $notes = [
            ReportStatus::Verified->value => 'Diverifikasi oleh Damkar Kalimantan',
            ReportStatus::Handled->value => 'Petugas menuju lokasi',
            ReportStatus::Finished->value => 'Penanganan selesai, lokasi sudah aman',
            ReportStatus::Hoax->value => 'Bukan kebakaran hutan, sumber asap dari sampah rumah tangga',
        ];
        $path = [
            ReportStatus::Verifying->value => [],
            ReportStatus::Verified->value => [ReportStatus::Verified],
            ReportStatus::Handled->value => [ReportStatus::Verified, ReportStatus::Handled],
            ReportStatus::Finished->value => [ReportStatus::Verified, ReportStatus::Handled, ReportStatus::Finished],
            ReportStatus::Hoax->value => [ReportStatus::Hoax],
        ];

        // Dimasukkan dari yang paling lama, supaya nomor urut kode per hari sesuai waktu.
        foreach (array_reverse($samples) as [$userName, $category, $status, $photo, $time, $title, $description, $address, $city, $province, $lat, $lng]) {
            $report = new Report([
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'address' => $address,
                'city' => $city,
                'province' => $province,
                'latitude' => $lat,
                'longitude' => $lng,
            ]);
            $report->user()->associate($users[$userName]);
            // status dan waktu sengaja tidak fillable: hanya diatur sistem, bukan dari form.
            $report->forceFill(['status' => $status, 'created_at' => $time, 'updated_at' => $time])->save();

            if ($photo) {
                $report->photos()->create(['path' => $photos[$photo]]);
            }

            foreach ($path[$status->value] as $i => $step) {
                $at = $time->copy()->addMinutes(14 + $i);
                $report->updates()->make(['status' => $step, 'note' => $notes[$step->value]])
                    ->forceFill(['created_at' => $at, 'updated_at' => $at])
                    ->save();
            }
        }
    }
}
