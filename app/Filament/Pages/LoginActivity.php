<?php

namespace App\Filament\Pages;

use App\Models\Nas;
use App\Models\RadAcct;
use App\Models\RadiusAccount;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LoginActivity extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-table';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $title = 'Login Activity';
    protected static string $view = 'filament.pages.login-activity';

    public $usernameFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $nasFilter = '';
    public $statusFilter = '';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.reports');
    }

    protected function getTableQuery(): Builder
    {
        $query = RadAcct::query()
            ->select([
                'radacct.*',
                DB::raw('(acctinputoctets + acctoutputoctets) as total_bytes'),
            ]);

        if ($this->usernameFilter) {
            $query->where('username', 'like', "%{$this->usernameFilter}%");
        }

        if ($this->dateFrom) {
            $query->where('acctstarttime', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->where('acctstarttime', '<=', $this->dateTo . ' 23:59:59');
        }

        if ($this->nasFilter) {
            $query->where('nasipaddress', $this->nasFilter);
        }

        if ($this->statusFilter === 'active') {
            $query->whereNull('acctstoptime');
        } elseif ($this->statusFilter === 'ended') {
            $query->whereNotNull('acctstoptime');
        }

        return $query->latest('acctstarttime');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('username')
                ->label('Username')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('radiusAccount.full_name')
                ->label('Full Name')
                ->getStateUsing(function ($record) {
                    $account = RadiusAccount::where('username', $record->username)->first();
                    return $account ? $account->full_name : '-';
                }),
            Tables\Columns\TextColumn::make('nasipaddress')
                ->label('NAS / Location')
                ->formatStateUsing(function ($state) {
                    $nas = Nas::where('nasname', $state)->first();
                    if ($nas) {
                        $loc = trim("{$nas->building} {$nas->floor}");
                        return $loc ? "{$nas->shortname} ({$loc})" : $nas->shortname;
                    }
                    return $state;
                })
                ->sortable(),
            Tables\Columns\TextColumn::make('callingstationid')
                ->label('MAC Address'),
            Tables\Columns\TextColumn::make('framedipaddress')
                ->label('IP Address'),
            Tables\Columns\TextColumn::make('acctstarttime')
                ->label('Start Time')
                ->dateTime('M d, Y H:i:s')
                ->sortable(),
            Tables\Columns\TextColumn::make('acctstoptime')
                ->label('End Time')
                ->dateTime('M d, Y H:i:s'),
            Tables\Columns\TextColumn::make('acctsessiontime')
                ->label('Duration')
                ->formatStateUsing(fn ($state) => $state ? gmdate('H:i:s', $state) : 'Active'),
            Tables\Columns\TextColumn::make('total_bytes')
                ->label('Data Used')
                ->formatStateUsing(function ($state) {
                    if ($state >= 1073741824) return round($state / 1073741824, 2) . ' GB';
                    if ($state >= 1048576) return round($state / 1048576, 2) . ' MB';
                    if ($state >= 1024) return round($state / 1024, 2) . ' KB';
                    return $state . ' B';
                }),
            Tables\Columns\BadgeColumn::make('acctterminatecause')
                ->label('Termination')
                ->colors([
                    'success' => 'User-Request',
                    'danger' => 'Lost-Carrier',
                    'warning' => 'Idle-Timeout',
                    'primary' => 'Session-Timeout',
                ]),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->getStateUsing(fn ($record) => $record->acctstoptime ? 'Ended' : 'Active')
                ->colors([
                    'success' => 'Active',
                    'secondary' => 'Ended',
                ]),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\Filter::make('username')
                ->form([\Filament\Forms\Components\TextInput::make('username')->label('Username')])
                ->query(fn ($query, $data) => $data['username'] ? $query->where('username', 'like', "%{$data['username']}%") : $query),
            Tables\Filters\Filter::make('date_range')
                ->form([
                    \Filament\Forms\Components\DatePicker::make('from')->label('From'),
                    \Filament\Forms\Components\DatePicker::make('until')->label('Until'),
                ])
                ->query(fn ($query, $data) => $query
                    ->when($data['from'], fn ($q) => $q->where('acctstarttime', '>=', $data['from']))
                    ->when($data['until'], fn ($q) => $q->where('acctstarttime', '<=', $data['until'] . ' 23:59:59'))),
            Tables\Filters\SelectFilter::make('nasipaddress')
                ->label('NAS Device')
                ->options(fn () => Nas::pluck('shortname', 'nasname')->toArray()),
            Tables\Filters\SelectFilter::make('status')
                ->options(['active' => 'Active', 'ended' => 'Ended'])
                ->query(fn ($query, $data) => $data['value'] === 'active'
                    ? $query->whereNull('acctstoptime')
                    : ($data['value'] === 'ended' ? $query->whereNotNull('acctstoptime') : $query)),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view_details')
                ->label('Details')
                ->icon('heroicon-o-eye')
                ->action(function ($record) {
                    $this->dispatchBrowserEvent('open-session-detail', [
                        'session' => $record->toArray(),
                        'nas' => Nas::where('nasname', $record->nasipaddress)->first(),
                        'account' => RadiusAccount::where('username', $record->username)->first(),
                    ]);
                }),
        ];
    }


}
