<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NasResource\Pages;
use App\Models\Nas;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class NasResource extends Resource
{
    protected static ?string $model = Nas::class;

    protected static ?string $navigationIcon = 'heroicon-o-server';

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
                        Forms\Components\TextInput::make('nasname')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('shortname')
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->options([
                                'mikrotik' => 'Mikrotik',
                                'cisco' => 'Cisco',
                                'linux' => 'Linux',
                                'other' => 'Other',
                            ]),
                        Forms\Components\TextInput::make('secret')
                            ->password()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('api_port')
                            ->numeric()
                            ->default(8728),
                        Forms\Components\TextInput::make('api_username')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('api_password')
                            ->password()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('community')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535),
                        Forms\Components\TextInput::make('building')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('floor')
                            ->maxLength(255),
                        Forms\Components\Toggle::make('is_active'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nasname')
                    ->searchable(),
                Tables\Columns\TextColumn::make('shortname'),
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'secondary' => ['mikrotik', 'cisco', 'linux', 'other'],
                    ]),
                Tables\Columns\TextColumn::make('building'),
                Tables\Columns\TextColumn::make('floor'),
                Tables\Columns\BooleanColumn::make('is_active'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'mikrotik' => 'Mikrotik',
                        'cisco' => 'Cisco',
                        'linux' => 'Linux',
                        'other' => 'Other',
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
            'index' => Pages\ListNas::route('/'),
            'create' => Pages\CreateNas::route('/create'),
            'edit' => Pages\EditNas::route('/{record}/edit'),
        ];
    }
}
