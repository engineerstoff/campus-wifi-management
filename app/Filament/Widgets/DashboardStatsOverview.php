<?php
namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\RadiusAccount;
use App\Models\Receipt;
use App\Models\RadAcct;
use App\Models\UserDevice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class DashboardStatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        $totalStudents = RadiusAccount::where('account_type', 'student')->count();
        $totalStaff = RadiusAccount::where('account_type', 'staff')->count();
        $onlineUsers = RadAcct::active()->count();
        $offlineUsers = RadiusAccount::where('is_online', false)->where('status', 'active')->count();
        $pendingDevices = UserDevice::where('status', 'pending')->count();
        $todayReceipts = Receipt::today()->sum('amount');
        $newUsers30d = RadiusAccount::where('created_at', '>=', now()->subDays(30))->count();
        $activeSessions = RadAcct::active()->count();
        
        return [
            Card::make('Total Students', number_format($totalStudents))
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('primary'),
            Card::make('Total Staff', number_format($totalStaff))
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('warning'),
            Card::make('Online Users', $onlineUsers)
                ->description("{$offlineUsers} active but offline")
                ->descriptionIcon('heroicon-o-signal')
                ->color('success'),
            Card::make('Pending Device Approvals', $pendingDevices)
                ->description('Devices awaiting MAC approval')
                ->descriptionIcon('heroicon-o-device-mobile')
                ->color('danger'),
            Card::make('New Connections (30d)', $newUsers30d)
                ->descriptionIcon('heroicon-o-user-add')
                ->color('primary'),
            Card::make("Today's Revenue", '$' . number_format($todayReceipts, 2))
                ->description('From all payments')
                ->descriptionIcon('heroicon-o-cash')
                ->color('success'),
        ];
    }
}
