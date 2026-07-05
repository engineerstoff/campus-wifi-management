<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserDeviceResource\Pages;
use App\Models\UserDevice;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class UserDeviceResource extends Resource
{
    protected static ?string $model = UserDevice::class;

    protected static ?string $navigationIcon = 'heroicon-o-device-mobile';

    protected static ?string $navigationGroup = 'User Management';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.users');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        Forms\Components\Select::make('radius_account_id')
                            ->relationship('radiusAccount', 'username')
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('mac_address')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('device_name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('device_type')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('os')
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'blocked' => 'Blocked',
                            ]),
                        Forms\Components\Textarea::make('notes')
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('radiusAccount.username'),
                Tables\Columns\TextColumn::make('mac_address'),
                Tables\Columns\TextColumn::make('device_name'),
                Tables\Columns\TextColumn::make('device_type'),
                Tables\Columns\BadgeColumn::make('status'),
                Tables\Columns\TextColumn::make('approved_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'blocked' => 'Blocked',
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserDevices::route('/'),
            'create' => Pages\CreateUserDevice::route('/create'),
            'edit' => Pages\EditUserDevice::route('/{record}/edit'),
        ];
    }
}
