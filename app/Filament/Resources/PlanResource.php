<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlanResource\Pages;
use App\Models\Plan;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationGroup = 'Billing';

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
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->options([
                                'monthly' => 'Monthly',
                                'weekly' => 'Weekly',
                                'daily' => 'Daily',
                                'hourly' => 'Hourly',
                                'lifetime' => 'Lifetime',
                            ]),
                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('speed_up')
                            ->label('Upload Kbps')
                            ->numeric(),
                        Forms\Components\TextInput::make('speed_down')
                            ->label('Download Kbps')
                            ->numeric(),
                        Forms\Components\TextInput::make('data_limit')
                            ->label('Data Limit (MB)')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\TextInput::make('time_limit')
                            ->label('Time Limit (minutes)')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\TextInput::make('validity_days')
                            ->numeric()
                            ->default(30),
                        Forms\Components\Toggle::make('is_active'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('type'),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD', true),
                Tables\Columns\TextColumn::make('speed_down')
                    ->formatStateUsing(fn ($state) => "{$state} Kbps"),
                Tables\Columns\TextColumn::make('speed_up')
                    ->formatStateUsing(fn ($state) => "{$state} Kbps"),
                Tables\Columns\BooleanColumn::make('is_active'),
                Tables\Columns\TextColumn::make('validity_days'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'monthly' => 'Monthly',
                        'weekly' => 'Weekly',
                        'daily' => 'Daily',
                        'hourly' => 'Hourly',
                        'lifetime' => 'Lifetime',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}
