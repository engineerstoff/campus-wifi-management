<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoucherResource\Pages;
use App\Models\Voucher;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Voucher Management';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.billing');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->maxLength(255),
                        Forms\Components\Select::make('plan_id')
                            ->relationship('plan', 'name')
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'time' => 'Time',
                                'data' => 'Data',
                                'both' => 'Both',
                            ]),
                        Forms\Components\TextInput::make('duration_minutes')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\TextInput::make('data_limit_mb')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'available' => 'Available',
                                'used' => 'Used',
                                'expired' => 'Expired',
                                'disabled' => 'Disabled',
                            ]),
                        Forms\Components\DateTimePicker::make('expires_at'),
                        Forms\Components\Textarea::make('notes')
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('plan.name'),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('duration_minutes'),
                Tables\Columns\TextColumn::make('data_limit_mb'),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD', true),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'available',
                        'danger' => 'used',
                        'warning' => 'expired',
                        'secondary' => 'disabled',
                    ]),
                Tables\Columns\TextColumn::make('used_at')
                    ->dateTime(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'available' => 'Available',
                        'used' => 'Used',
                        'expired' => 'Expired',
                        'disabled' => 'Disabled',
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
            'index' => Pages\ListVouchers::route('/'),
            'create' => Pages\CreateVoucher::route('/create'),
            'edit' => Pages\EditVoucher::route('/{record}/edit'),
        ];
    }
}
