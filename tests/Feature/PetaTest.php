<?php

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;

function buatLaporan(string $judul, ReportStatus $status = ReportStatus::Verified): Report
{
    $laporan = User::factory()->create()->reports()->create([
        'category' => ReportCategory::Fire,
        'title' => $judul,
        'description' => 'Deskripsi laporan untuk pengujian halaman peta.',
        'address' => 'Jl. Contoh, Palangka Raya',
        'city' => 'Palangka Raya',
        'province' => 'Kalimantan Tengah',
        'latitude' => -2.2,
        'longitude' => 113.9,
    ]);
    $laporan->forceFill(['status' => $status])->save();

    return $laporan;
}

test('peta bisa dibuka tanpa login dan memuat titik laporan', function () {
    $laporan = buatLaporan('Api di lahan gambut');

    $this->get(route('peta'))
        ->assertOk()
        ->assertSee('reportMap', false)
        ->assertSee($laporan->code)
        ->assertSee('Api di lahan gambut');
});

test('laporan hoax tidak ditampilkan di peta', function () {
    buatLaporan('Laporan benar');
    buatLaporan('Laporan palsu', ReportStatus::Hoax);

    $this->get(route('peta'))
        ->assertSee('Laporan benar')
        ->assertDontSee('Laporan palsu');
});

test('tombol Buka di Peta di detail laporan mengarah ke pin laporan itu', function () {
    $laporan = buatLaporan('Api di lahan gambut');

    $this->get(route('laporan.show', $laporan))
        ->assertSee(route('peta', ['laporan' => $laporan->code]), false);

    $this->get(route('peta', ['laporan' => $laporan->code]))
        ->assertOk()
        ->assertSee($laporan->code);
});

test('peta tetap terbuka walau belum ada laporan', function () {
    $this->get(route('peta'))->assertOk();
});
