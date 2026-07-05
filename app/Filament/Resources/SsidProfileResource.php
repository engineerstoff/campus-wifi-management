<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SsidProfileResource\Pages;
use App\Models\SsidProfile;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class SsidProfileResource extends Resource
{
    protected static ?string $model = SsidProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-wifi';

    protected static ?string $navigationGroup = 'Network';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.network');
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
                        Forms\Components\TextInput::make('ssid')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vlan')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535),
                        Forms\Components\Toggle::make('is_active'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('ssid'),
                Tables\Columns\TextColumn::make('vlan'),
                Tables\Columns\TextColumn::make('description'),
                Tables\Columns\BooleanColumn::make('is_active'),
            ])
            ->filters([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSsidProfiles::route('/'),
            'create' => Pages\CreateSsidProfile::route('/create'),
            'edit' => Pages\EditSsidProfile::route('/{record}/edit'),
        ];
    }
}
