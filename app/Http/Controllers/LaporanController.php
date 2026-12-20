<?php

namespace App\Http\Controllers;

use App\Support\Laporan\LaporanDummy;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Sementara: ganti LaporanDummy dengan query Eloquent
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        if (! array_key_exists((string) $kategori, config('laporan.kategori'))) {
            $kategori = null;
        }

        $pencarian = trim((string) $request->query('q'));

        return view('laporan.index', [
            'laporan' => LaporanDummy::cari($pencarian, $kategori),
            'total' => LaporanDummy::total(),
            'kategoriAktif' => $kategori,
            'pencarian' => $pencarian,
        ]);
    }

    public function show(string $kode)
    {
        $laporan = LaporanDummy::temukan($kode);

        abort_if($laporan === null, 404);

        return view('laporan.show', compact('laporan'));
    }
}
