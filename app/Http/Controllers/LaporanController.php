<?php

namespace App\Http\Controllers;

use App\Enums\ReportCategory;
use App\Http\Requests\StoreLaporanRequest;
use App\Models\Report;
use App\Services\Geocoder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = ReportCategory::tryFrom((string) $request->query('kategori'));
        $pencarian = trim((string) $request->query('q'));

        $laporan = Report::query()
            ->with(['user', 'thumbnail'])
            ->when($kategori, fn (Builder $q) => $q->where('category', $kategori))
            ->when($pencarian !== '', function (Builder $q) use ($pencarian) {
                $q->where(function (Builder $q) use ($pencarian) {
                    foreach (['title', 'city', 'province', 'address'] as $kolom) {
                        $q->orWhere($kolom, 'like', '%'.$pencarian.'%');
                    }
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', [
            'laporan' => $laporan,
            'kategoriList' => ReportCategory::cases(),
            'kategoriAktif' => $kategori,
            'pencarian' => $pencarian,
        ]);
    }

    public function show(Report $laporan): View
    {
        $laporan->load(['user', 'photos', 'updates']);

        return view('laporan.show', ['laporan' => $laporan]);
    }

    /** Form laporan 2 langkah (isi data -> tinjau). Hanya untuk pengguna yang sudah login. */
    public function create(): View
    {
        return view('laporan.create', [
            'kategoriList' => ReportCategory::cases(),
        ]);
    }

    public function store(StoreLaporanRequest $request, Geocoder $geocoder): RedirectResponse
    {
        $data = $request->validated();

        // Lokasi tidak wajib. Kalau pin dipasang, alamat dihitung ulang di server
        // dari koordinat (tidak dipercaya dari browser) dan harus ditemukan.
        $lokasi = ['latitude' => null, 'longitude' => null, 'address' => null, 'city' => null, 'province' => null];
        if (isset($data['latitude'], $data['longitude'])) {
            $alamat = $geocoder->reverse((float) $data['latitude'], (float) $data['longitude']);
            if ($alamat === null) {
                throw ValidationException::withMessages([
                    'latitude' => 'Alamat lokasi belum bisa ditentukan. Coba kirim lagi, atau hapus lokasi.',
                ]);
            }
            $lokasi = ['latitude' => $data['latitude'], 'longitude' => $data['longitude'], ...$alamat];
        }

        $disimpan = [];

        try {
            $laporan = DB::transaction(function () use ($request, $data, $lokasi, &$disimpan) {
                $laporan = $request->user()->reports()->create([
                    'category' => $data['category'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                    ...$lokasi,
                ]);

                foreach ($request->file('photos') as $foto) {
                    $path = $foto->store('reports', 'public');
                    $disimpan[] = $path;
                    $laporan->photos()->create(['path' => $path]);
                }

                return $laporan;
            });
        } catch (Throwable $e) {
            // Jangan tinggalkan file yatim kalau penyimpanan ke database gagal.
            Storage::disk('public')->delete($disimpan);
            throw $e;
        }

        return redirect()->route('laporan.terkirim', $laporan);
    }

    /** Halaman "Laporan Terkirim!". Hanya pemilik laporan yang boleh melihat. */
    public function terkirim(Request $request, Report $laporan): View
    {
        abort_unless($laporan->user_id === $request->user()->id, 403);

        return view('laporan.terkirim', ['laporan' => $laporan]);
    }
}
