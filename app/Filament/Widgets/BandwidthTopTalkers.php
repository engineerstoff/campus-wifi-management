<?php
namespace App\Filament\Widgets;

use App\Models\RadAcct;
use Filament\Widgets\BarChartWidget;
use Illuminate\Support\Facades\DB;

class BandwidthTopTalkers extends BarChartWidget
{
    protected static ?string $heading = 'Top Data Users (Today)';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $top = RadAcct::select(
            'username',
            DB::raw('SUM(acctinputoctets + acctoutputoctets) as total_bytes')
        )
            ->whereDate('acctstarttime', today())
            ->groupBy('username')
            ->orderByDesc('total_bytes')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Data Used (GB)',
                    'data' => $top->map(fn ($r) => round($r->total_bytes / 1073741824, 2))->toArray(),
                    'backgroundColor' => '#4F46E5',
                ],
            ],
            'labels' => $top->pluck('username')->toArray(),
        ];
    }
}
