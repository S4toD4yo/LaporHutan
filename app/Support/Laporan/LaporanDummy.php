<?php

namespace App\Support\Laporan;

/**
 * Data contoh untuk tampilan. Hapus setelah backend siap.
 * Bentuk satu laporan: lihat isi semua() di bawah.
 */
class LaporanDummy
{
    public static function semua(): array
    {
        return [
            self::buat([
                'kode' => 'LH-131026-002',
                'judul' => 'Api terlihat di lahan gambut dekat Jl. Tjilik Riwut KM 12',
                'deskripsi' => 'Api menyebar di lahan gambut, asap mulai menutupi jalan.',
                'kategori' => 'kebakaran',
                'status' => 'ditangani',
                'waktu_relatif' => '2 jam lalu',
                'dikirim_pada' => '13 Okt 2026, 17:40 WIB',
                'lokasi' => 'Palangka Raya, Kalimantan Tengah',
                'alamat' => 'Jl. Tjilik Riwut KM 12, Palangka Raya, Kalimantan Tengah',
                'lat' => -2.1936, 'lng' => 113.9296,
                'pelapor' => ['nama' => 'Rina A.'],
            ]),
            self::buat([
                'kode' => 'LH-131026-001',
                'judul' => 'Asap tebal menutupi jalan, jarak pandang di bawah 100 m',
                'deskripsi' => 'Terlihat asap tebal dan api di sisi timur jalan, sekitar 200 meter dari pemukiman warga.',
                'kategori' => 'asap',
                'status' => 'ditangani',
                'waktu_relatif' => '5 jam lalu',
                'dikirim_pada' => '13 Okt 2026, 16:15 WIB',
                'lokasi' => 'Kapuas, Kalimantan Tengah',
                'alamat' => 'Bagugus - Bukit Batu, Muroi Raya, Kec. Mantangai, Kabupaten Kapuas, Kalimantan Tengah 73553',
                'lat' => -1.8095, 'lng' => 114.2873,
                'pelapor' => ['nama' => 'Satoriya Kobayashi'],
            ]),
            self::buat([
                'kode' => 'LH-121026-004',
                'judul' => 'Truk pengangkut kayu gelondongan keluar dari kawasan lindung',
                'deskripsi' => 'Beberapa truk terlihat keluar dari jalur tanpa izin pada malam hari.',
                'kategori' => 'penebangan',
                'status' => 'diverifikasi',
                'waktu_relatif' => '1 hari lalu',
                'dikirim_pada' => '12 Okt 2026, 21:05 WIB',
                'lokasi' => 'Katingan, Kalimantan Tengah',
                'alamat' => 'Jalan Poros Katingan, Kabupaten Katingan, Kalimantan Tengah',
                'lat' => -1.8667, 'lng' => 113.4167,
                'pelapor' => ['nama' => 'Budi S.'],
            ]),
            self::buat([
                'kode' => 'LH-121026-003',
                'judul' => 'Jerat satwa ditemukan di jalur patroli warga',
                'deskripsi' => 'Ditemukan beberapa jerat kawat di jalur yang biasa dilewati satwa.',
                'kategori' => 'perburuan',
                'status' => 'diverifikasi',
                'waktu_relatif' => '1 hari lalu',
                'dikirim_pada' => '12 Okt 2026, 09:30 WIB',
                'lokasi' => 'Seruyan, Kalimantan Tengah',
                'alamat' => 'Desa Pembuang Hulu, Kabupaten Seruyan, Kalimantan Tengah',
                'lat' => -2.5333, 'lng' => 112.9667,
                'pelapor' => ['nama' => 'Dewi L.'],
            ]),
            self::buat([
                'kode' => 'LH-111026-002',
                'judul' => 'Limbah cair berwarna pekat mengalir ke anak sungai',
                'deskripsi' => 'Limbah diduga dari pabrik di hulu, air sungai berubah warna dan berbau.',
                'kategori' => 'limbah',
                'status' => 'ditangani',
                'waktu_relatif' => '2 hari lalu',
                'dikirim_pada' => '11 Okt 2026, 14:20 WIB',
                'lokasi' => 'Barito Selatan, Kalimantan Tengah',
                'alamat' => 'Desa Jenamas, Kabupaten Barito Selatan, Kalimantan Tengah',
                'lat' => -1.8, 'lng' => 114.8,
                'pelapor' => ['nama' => 'Agus P.'],
            ]),
            self::buat([
                'kode' => 'LH-101026-001',
                'judul' => 'Titik panas terpantau di area perkebunan dekat hutan lindung',
                'deskripsi' => 'Beberapa titik api kecil terlihat dari jalan desa pada sore hari.',
                'kategori' => 'asap',
                'status' => 'diverifikasi',
                'waktu_relatif' => '3 hari lalu',
                'dikirim_pada' => '10 Okt 2026, 15:10 WIB',
                'lokasi' => 'Pulang Pisau, Kalimantan Tengah',
                'alamat' => 'Kecamatan Kahayan Hilir, Kabupaten Pulang Pisau, Kalimantan Tengah',
                'lat' => -2.7, 'lng' => 114.2,
                'pelapor' => ['nama' => 'Rizky M.'],
            ]),
        ];
    }

    public static function total(): int
    {
        return 1284;
    }

    public static function cari(string $kataKunci = '', ?string $kategori = null): array
    {
        return array_values(array_filter(self::semua(), function (array $l) use ($kataKunci, $kategori) {
            if ($kategori !== null && $l['kategori'] !== $kategori) {
                return false;
            }

            return $kataKunci === ''
                || stripos($l['lokasi'].' '.$l['alamat'].' '.$l['judul'], $kataKunci) !== false;
        }));
    }

    public static function temukan(string $kode): ?array
    {
        foreach (self::semua() as $l) {
            if ($l['kode'] === $kode) {
                return $l;
            }
        }

        return null;
    }

    private static function buat(array $d): array
    {
        $d += ['thumbnail' => null];
        $d['pelapor'] += ['avatar' => null];
        $d['perkembangan'] = self::perkembangan($d['status'], $d['dikirim_pada']);

        return $d;
    }

    private static function perkembangan(string $status, string $dikirimPada): array
    {
        $tanggal = explode(',', $dikirimPada)[0];
        $ditangani = $status === 'ditangani';

        return [
            ['judul' => 'Laporan Dikirim', 'waktu' => $dikirimPada,
                'keterangan' => 'Laporan diterima sistem LaporHutan.', 'state' => 'done'],
            ['judul' => 'Diverifikasi Petugas', 'waktu' => $tanggal,
                'keterangan' => 'Diverifikasi oleh petugas wilayah.', 'state' => 'done'],
            ['judul' => 'Sedang Ditangani', 'waktu' => $ditangani ? $tanggal : null,
                'keterangan' => $ditangani ? 'Petugas menuju lokasi.' : 'Menunggu petugas menuju lokasi.',
                'state' => $ditangani ? 'current' : 'pending'],
            ['judul' => 'Selesai', 'waktu' => null,
                'keterangan' => 'Menunggu laporan hasil penanganan.', 'state' => 'pending'],
        ];
    }
}
