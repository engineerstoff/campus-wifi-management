<?php
namespace App\Filament\Widgets;

use App\Models\UserDevice;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentDeviceRegistrations extends BaseWidget
{
    protected static ?string $heading = 'Pending Device Registrations';
    protected static ?int $sort = 4;

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return UserDevice::where('status', 'pending')->latest()->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('radiusAccount.full_name')->label('User'),
            Tables\Columns\TextColumn::make('mac_address'),
            Tables\Columns\TextColumn::make('device_name'),
            Tables\Columns\BadgeColumn::make('status'),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ];
    }
}
