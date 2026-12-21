<?php

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Hash;

function buatAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    return $admin;
}

function laporanUntukAdmin(string $judul = 'Asap tebal di Kapuas'): Report
{
    return User::factory()->create()->reports()->create([
        'category' => ReportCategory::Smoke,
        'title' => $judul,
        'description' => 'Deskripsi laporan untuk pengujian panel admin.',
    ]);
}

test('tamu dan pengguna biasa tidak bisa membuka panel admin', function () {
    $laporan = laporanUntukAdmin();

    $this->get(route('admin.index'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('admin.index'))->assertForbidden();
    $this->patch(route('admin.laporan.status', $laporan), ['status' => 'finished'])->assertForbidden();

    expect($laporan->fresh()->status)->toBe(ReportStatus::Verifying);
});

test('peran admin tidak bisa diisi lewat form daftar', function () {
    $this->post(route('register'), [
        'name' => 'Penyusup', 'email' => 'penyusup@example.com', 'phone' => '081234567890',
        'password' => 'rahasia-123', 'password_confirmation' => 'rahasia-123', 'is_admin' => '1',
    ]);

    expect(User::where('email', 'penyusup@example.com')->first()?->isAdmin())->not->toBeTrue();
});

test('admin diarahkan ke panel admin setelah masuk', function () {
    $admin = buatAdmin();

    $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('admin.index'));
});

test('admin melihat daftar laporan dengan filter status', function () {
    laporanUntukAdmin('Laporan baru masuk');
    laporanUntukAdmin('Laporan sudah selesai')->changeStatus(ReportStatus::Finished);

    $this->actingAs(buatAdmin())
        ->get(route('admin.index', ['status' => 'verifying']))
        ->assertOk()
        ->assertSee('Laporan baru masuk')
        ->assertDontSee('Laporan sudah selesai');
});

test('admin memverifikasi laporan dan catatannya masuk ke perkembangan laporan', function () {
    $laporan = laporanUntukAdmin();

    $this->actingAs(buatAdmin())
        ->patch(route('admin.laporan.status', $laporan), ['status' => 'verified', 'note' => 'Diverifikasi oleh Damkar Kapuas'])
        ->assertRedirect(route('admin.laporan.show', $laporan))
        ->assertSessionHas('berhasil');

    expect($laporan->fresh()->status)->toBe(ReportStatus::Verified);

    $this->get(route('laporan.show', $laporan))
        ->assertSee('Diverifikasi')
        ->assertSee('Diverifikasi oleh Damkar Kapuas');
});

test('status yang dimundurkan menghapus tahap sesudahnya dari riwayat', function () {
    $laporan = laporanUntukAdmin();
    $laporan->changeStatus(ReportStatus::Verified);
    $laporan->changeStatus(ReportStatus::Handled);
    $laporan->changeStatus(ReportStatus::Finished);

    $this->actingAs(buatAdmin())
        ->patch(route('admin.laporan.status', $laporan), ['status' => 'verified']);

    expect($laporan->fresh()->status)->toBe(ReportStatus::Verified)
        ->and($laporan->updates()->pluck('status')->map->value->all())->toBe(['verified']);
});

test('laporan hoax disembunyikan dari peta', function () {
    $laporan = laporanUntukAdmin();
    $laporan->forceFill(['latitude' => -2.2, 'longitude' => 113.9, 'address' => 'Jl. Uji', 'city' => 'Palangka Raya', 'province' => 'Kalimantan Tengah'])->save();

    $this->actingAs(buatAdmin())
        ->patch(route('admin.laporan.status', $laporan), ['status' => 'hoax', 'note' => 'Foto lama dari tahun lalu']);

    expect($laporan->fresh()->status)->toBe(ReportStatus::Hoax);
    $this->get(route('peta'))->assertDontSee($laporan->code);
});

test('status yang tidak dikenal ditolak', function () {
    $laporan = laporanUntukAdmin();

    $this->actingAs(buatAdmin())
        ->patch(route('admin.laporan.status', $laporan), ['status' => 'dihapus'])
        ->assertSessionHasErrors('status');

    expect($laporan->fresh()->status)->toBe(ReportStatus::Verifying);
});

test('AdminSeeder membuat akun admin dari .env', function () {
    config(['services.admin.email' => 'admin-uji@example.com', 'services.admin.password' => 'kata-sandi-uji']);

    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin-uji@example.com')->sole();
    expect($admin->isAdmin())->toBeTrue()
        ->and(Hash::check('kata-sandi-uji', $admin->password))->toBeTrue();
});
