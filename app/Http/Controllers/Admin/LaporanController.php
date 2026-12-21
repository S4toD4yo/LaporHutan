<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Panel admin: daftar laporan per status, verifikasi, dan ubah status. */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $status = ReportStatus::tryFrom((string) $request->query('status'));
        $pencarian = trim((string) $request->query('q'));

        $laporan = Report::query()
            ->with(['user', 'thumbnail'])
            ->when($status, fn (Builder $q) => $q->where('status', $status))
            ->when($pencarian !== '', function (Builder $q) use ($pencarian) {
                $q->where(function (Builder $q) use ($pencarian) {
                    foreach (['code', 'title', 'city', 'province'] as $kolom) {
                        $q->orWhere($kolom, 'like', '%'.$pencarian.'%');
                    }
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Jumlah laporan per status untuk tab filter.
        $jumlah = Report::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.index', [
            'laporan' => $laporan,
            'statusList' => ReportStatus::cases(),
            'statusAktif' => $status,
            'pencarian' => $pencarian,
            'jumlah' => $jumlah,
            'totalSemua' => $jumlah->sum(),
        ]);
    }

    public function show(Report $laporan): View
    {
        $laporan->load(['user', 'photos', 'updates']);

        return view('admin.show', [
            'laporan' => $laporan,
            'statusList' => ReportStatus::cases(),
        ]);
    }

    public function updateStatus(Request $request, Report $laporan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Pilih status baru.',
            'status.enum' => 'Status tidak dikenal.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ]);

        $status = ReportStatus::from($data['status']);
        $laporan->changeStatus($status, $data['note'] ?? null);

        return redirect()
            ->route('admin.laporan.show', $laporan)
            ->with('berhasil', "Status laporan diubah menjadi \"{$status->label()}\".");
    }
}
