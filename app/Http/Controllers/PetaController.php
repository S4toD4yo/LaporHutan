<?php

namespace App\Http\Controllers;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    /**
     * Peta persebaran laporan. Data titik langsung ditanam di halaman (jumlahnya masih kecil).
     * ?laporan=LH-... membuka pop-up laporan itu (dari tombol "Buka di Peta" di Detail).
     */
    public function __invoke(Request $request): View
    {
        $titik = Report::query()
            ->where('status', '!=', ReportStatus::Hoax)
            ->whereNotNull('latitude') // laporan tanpa lokasi tidak punya titik di peta
            ->with('thumbnail')
            ->latest()
            ->get()
            ->map(fn (Report $r) => [
                'code' => $r->code,
                'title' => $r->title,
                'category' => $r->category->value,
                'status' => $r->status->value,
                'statusLabel' => $r->status->label(),
                'lat' => $r->latitude,
                'lng' => $r->longitude,
                'place' => $r->city.', '.$r->province,
                'time' => $r->created_at->diffForHumans(),
                'photo' => $r->thumbnail?->url(),
                'url' => route('laporan.show', $r),
            ]);

        return view('peta', [
            'titik' => $titik,
            'kategoriList' => ReportCategory::cases(),
            'fokus' => $request->query('laporan'),
        ]);
    }
}
