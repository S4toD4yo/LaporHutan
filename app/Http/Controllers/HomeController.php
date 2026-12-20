<?php

namespace App\Http\Controllers;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $statusCounts = Report::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pages.home', [
            'stats' => [
                'total' => $statusCounts->sum(),
                'handled' => $statusCounts[ReportStatus::Handled->value] ?? 0,
                'finished' => $statusCounts[ReportStatus::Finished->value] ?? 0,
            ],
            'categories' => ReportCategory::cases(),
            'latestReports' => Report::query()
                ->where('status', '!=', ReportStatus::Hoax)
                ->with(['user', 'thumbnail'])
                ->latest()
                ->take(2)
                ->get(),
        ]);
    }
}
