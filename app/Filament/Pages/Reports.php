<?php
namespace App\Filament\Pages;

use App\Models\Invoice;
use App\Models\RadiusAccount;
use App\Models\Receipt;
use App\Models\Voucher;
use App\Models\UserDevice;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Reports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Reports';
    protected static string $view = 'filament.pages.reports';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.reports');
    }

    protected function getViewData(): array
    {
        return [
            'totalStudents' => RadiusAccount::where('account_type', 'student')->count(),
            'totalStaff' => RadiusAccount::where('account_type', 'staff')->count(),
            'activeUsers' => RadiusAccount::where('status', 'active')->count(),
            'totalRevenue' => Receipt::sum('amount'),
            'totalDevices' => UserDevice::count(),
            'pendingDevices' => UserDevice::where('status', 'pending')->count(),
            'totalVouchers' => Voucher::count(),
            'usedVouchers' => Voucher::where('status', 'used')->count(),
            'departmentCounts' => RadiusAccount::select('departments.name', DB::raw('COUNT(*) as total'))
                ->join('departments', 'radius_accounts.department_id', '=', 'departments.id')
                ->groupBy('departments.name')
                ->orderByDesc('total')
                ->get()->toArray(),
            'accountTypeBreakdown' => RadiusAccount::select('account_type', DB::raw('COUNT(*) as total'))
                ->groupBy('account_type')->get()->toArray(),
        ];
    }
}
