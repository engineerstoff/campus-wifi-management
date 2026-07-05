<?php
namespace App\Filament\Widgets;

use App\Models\RadAcct;
use Filament\Widgets\LineChartWidget;
use Illuminate\Support\Facades\DB;

class ActiveSessionsChart extends LineChartWidget
{
    protected static ?string $heading = 'Concurrent Sessions (Last 24h)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = RadAcct::select(
            DB::raw("DATE_FORMAT(acctstarttime, '%Y-%m-%d %H:00:00') as hour"),
            DB::raw('COUNT(*) as total')
        )
            ->where('acctstarttime', '>=', now()->subHours(24))
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('total', 'hour')
            ->toArray();

        $hours = collect(range(23, 0, -1))
            ->map(fn ($i) => now()->subHours($i)->format('Y-m-d H:00:00'));

        $values = $hours->map(fn ($hour) => $data[$hour] ?? 0);

        return [
            'datasets' => [
                [
                    'label' => 'Active Sessions',
                    'data' => $values->toArray(),
                    'borderColor' => '#10B981',
                    'fill' => false,
                ],
            ],
            'labels' => $hours->map(fn ($h) => \Carbon\Carbon::parse($h)->format('H:00'))->toArray(),
        ];
    }
}
