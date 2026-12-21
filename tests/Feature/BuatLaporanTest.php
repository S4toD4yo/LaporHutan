<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

// Jawaban palsu Nominatim, supaya test tidak memanggil internet.
function fakeNominatim(): void
{
    Http::fake([
        'nominatim.openstreetmap.org/*' => Http::response([
            'display_name' => 'Bagugus - Bukit Batu, Muroi Raya, Kec. Mantangai, Kabupaten Kapuas, Kalimantan Tengah, 73553, Indonesia',
            'address' => ['county' => 'Kabupaten Kapuas', 'state' => 'Kalimantan Tengah'],
        ]),
    ]);
}

function laporanValid(array $ubah = []): array
{
    return array_merge([
        'photos' => [UploadedFile::fake()->image('api.jpg', 800, 600)],
        'category' => 'smoke',
        'latitude' => -1.8095,
        'longitude' => 114.2873,
        'title' => 'Asap tebal menutupi jalan',
        'description' => 'Terlihat asap tebal dan api di sisi timur jalan, sekitar 200 meter dari pemukiman.',
        'agreement' => '1',
    ], $ubah);
}

beforeEach(function () {
    Storage::fake('public');
});

test('tamu diarahkan ke halaman login saat membuka form', function () {
    $this->get(route('laporan.create'))->assertRedirect(route('login'));
});

test('pengguna yang login bisa membuka form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('laporan.create'))
        ->assertOk()
        ->assertSee('Form Laporan');
});

test('laporan tersimpan lengkap dengan foto dan alamat dari server', function () {
    fakeNominatim();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('laporan.store'), laporanValid([
        // Alamat dari browser harus diabaikan; server menghitung ulang dari koordinat.
        'address' => 'Alamat palsu',
        'city' => 'Kota palsu',
        // Status juga tidak boleh diatur dari form.
        'status' => 'finished',
    ]));

    $laporan = Report::sole();
    $response->assertRedirect(route('laporan.terkirim', $laporan));

    expect($laporan->user_id)->toBe($user->id)
        ->and($laporan->status)->toBe(ReportStatus::Verifying)
        ->and($laporan->city)->toBe('Kapuas')
        ->and($laporan->province)->toBe('Kalimantan Tengah')
        ->and($laporan->address)->not->toContain('Indonesia')
        ->and($laporan->code)->toMatch('/^LH-\d{6}-001$/')
        ->and($laporan->photos)->toHaveCount(1);

    Storage::disk('public')->assertExists($laporan->photos->first()->path);
});

test('lokasi tidak wajib: laporan tanpa pin tetap tersimpan', function () {
    Http::fake(); // tidak boleh ada panggilan geocoding sama sekali

    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid(['latitude' => null, 'longitude' => null]))
        ->assertSessionHasNoErrors();

    $laporan = Report::sole();
    expect($laporan->latitude)->toBeNull()
        ->and($laporan->address)->toBeNull()
        ->and($laporan->city)->toBeNull();
    Http::assertNothingSent();

    $this->get(route('laporan.show', $laporan))->assertOk()->assertSee('Pelapor tidak mencantumkan lokasi.');
    $this->get(route('laporan.index'))->assertOk()->assertSee('Lokasi tidak dicantumkan');
    $this->get(route('peta'))->assertOk()->assertDontSee($laporan->code);
});

test('koordinat lokasi harus berpasangan', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid(['longitude' => null]))
        ->assertSessionHasErrors('longitude');

    expect(Report::count())->toBe(0);
});

test('form ditolak kalau data belum lengkap', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid([
            'photos' => [],
            'category' => 'gempa',
            'description' => 'terlalu pendek',
            'agreement' => null,
        ]))
        ->assertSessionHasErrors(['photos', 'category', 'description', 'agreement']);

    expect(Report::count())->toBe(0);
});

test('maksimal 5 foto', function () {
    $foto = fn () => UploadedFile::fake()->image('a.jpg');

    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid(['photos' => [$foto(), $foto(), $foto(), $foto(), $foto(), $foto()]]))
        ->assertSessionHasErrors('photos');
});

test('laporan tidak disimpan kalau alamat gagal ditentukan', function () {
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response(['error' => 'Unable to geocode'])]);

    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid())
        ->assertSessionHasErrors('latitude');

    expect(Report::count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

test('halaman terkirim hanya untuk pemilik laporan', function () {
    fakeNominatim();
    $pemilik = User::factory()->create();
    $this->actingAs($pemilik)->post(route('laporan.store'), laporanValid());
    $laporan = Report::sole();

    $this->actingAs($pemilik)->get(route('laporan.terkirim', $laporan))
        ->assertOk()
        ->assertSee($laporan->code)
        ->assertSee('Proses Verifikasi');

    $this->actingAs(User::factory()->create())
        ->get(route('laporan.terkirim', $laporan))
        ->assertForbidden();
});

test('endpoint alamat mengembalikan kota dan provinsi', function () {
    fakeNominatim();

    $this->actingAs(User::factory()->create())
        ->getJson(route('lokasi.alamat', ['lat' => -1.8095, 'lng' => 114.2873]))
        ->assertOk()
        ->assertJson(['city' => 'Kapuas', 'province' => 'Kalimantan Tengah']);
});

test('endpoint alamat mengembalikan 502 kalau Nominatim gagal', function () {
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response('', 500)]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('lokasi.alamat', ['lat' => 1, 'lng' => 1]))
        ->assertStatus(502);
});

// ---------- Batas kirim laporan (OWASP API4:2023) ----------

test('maksimal 5 laporan per menit per akun, lalu ditolak dengan pesan', function () {
    fakeNominatim();
    $user = User::factory()->create();

    foreach (range(1, 5) as $_) {
        $this->actingAs($user)->post(route('laporan.store'), laporanValid())->assertSessionHasNoErrors();
    }

    $this->actingAs($user)
        ->from(route('laporan.create'))
        ->post(route('laporan.store'), laporanValid())
        ->assertRedirect(route('laporan.create'))
        ->assertSessionHasErrors('limit');

    expect(Report::count())->toBe(5);

    // Seperti browser: ikuti redirect, pesan harus tampil di form
    $this->actingAs($user)
        ->from(route('laporan.create'))
        ->followingRedirects()
        ->post(route('laporan.store'), laporanValid())
        ->assertSee('Kamu sudah mengirim terlalu banyak laporan')
        ->assertDontSee('Pilih ulang foto kejadian');
});

test('batas per menit tidak memblokir akun lain', function () {
    fakeNominatim();
    $pengirim = User::factory()->create();

    foreach (range(1, 6) as $_) {
        $this->actingAs($pengirim)->post(route('laporan.store'), laporanValid());
    }

    $this->actingAs(User::factory()->create())
        ->post(route('laporan.store'), laporanValid())
        ->assertSessionHasNoErrors();
});

test('maksimal 20 laporan per hari per akun', function () {
    fakeNominatim();
    $user = User::factory()->create();

    // 4 gelombang x 5 laporan, tiap gelombang beda menit supaya batas per menit tidak kena
    foreach (range(1, 4) as $_) {
        foreach (range(1, 5) as $__) {
            $this->actingAs($user)->post(route('laporan.store'), laporanValid())->assertSessionHasNoErrors();
        }
        $this->travel(2)->minutes();
    }

    $this->actingAs($user)
        ->post(route('laporan.store'), laporanValid())
        ->assertSessionHasErrors('limit');

    expect(Report::count())->toBe(20);

    // Besoknya boleh lagi
    $this->travel(1)->days();
    $this->actingAs($user)->post(route('laporan.store'), laporanValid())->assertSessionHasNoErrors();
});