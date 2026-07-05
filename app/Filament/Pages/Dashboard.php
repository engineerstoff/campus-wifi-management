<?php
namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\ActiveSessionsChart;
use App\Filament\Widgets\BandwidthTopTalkers;
use App\Filament\Widgets\RecentDeviceRegistrations;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Dashboard';

    protected function getWidgets(): array
    {
        return [
            DashboardStatsOverview::class,
            ActiveSessionsChart::class,
            BandwidthTopTalkers::class,
            RecentDeviceRegistrations::class,
        ];
    }
}
