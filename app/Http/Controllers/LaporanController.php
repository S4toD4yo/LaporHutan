<?php

namespace App\Http\Controllers;

use App\Enums\ReportCategory;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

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
}
