<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RadiusAccountResource\Pages;
use App\Models\RadiusAccount;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;

class RadiusAccountResource extends Resource
{
    protected static ?string $model = RadiusAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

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
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('username')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('student_id')
                                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('staff_id')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('password')
                                    ->password()
                                    ->dehydrated(fn ($state) => filled($state))
                                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('first_name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('last_name')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('phone')
                                    ->maxLength(255),
                                Forms\Components\Select::make('account_type')
                                    ->options([
                                        'student' => 'Student',
                                        'staff' => 'Staff',
                                        'guest' => 'Guest',
                                    ]),
                                Forms\Components\Select::make('plan_id')
                                    ->relationship('plan', 'name'),
                                Forms\Components\Select::make('nas_id')
                                    ->relationship('nas', 'shortname'),
                                Forms\Components\Select::make('department_id')
                                    ->relationship('department', 'name'),
                                Forms\Components\Select::make('user_group_id')
                                    ->relationship('userGroup', 'name'),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'active' => 'Active',
                                        'suspended' => 'Suspended',
                                        'expired' => 'Expired',
                                        'disabled' => 'Disabled',
                                    ]),
                                Forms\Components\TextInput::make('balance')
                                    ->numeric()
                                    ->prefix('$'),
                                Forms\Components\TextInput::make('credit_limit')
                                    ->numeric()
                                    ->prefix('$'),
                                Forms\Components\TextInput::make('batch_year')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('program')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('room_number')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('building')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('id_card_number')
                                    ->maxLength(255),
                                Forms\Components\DatePicker::make('date_of_birth'),
                                Forms\Components\Select::make('gender')
                                    ->options([
                                        'male' => 'Male',
                                        'female' => 'Female',
                                        'other' => 'Other',
                                    ]),
                                Forms\Components\TextInput::make('emergency_contact')
                                    ->maxLength(255),
                                Forms\Components\DateTimePicker::make('expires_at'),
                                Forms\Components\Textarea::make('address')
                                    ->maxLength(65535),
                                Forms\Components\Textarea::make('notes')
                                    ->maxLength(65535),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('username')
                    ->searchable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name'),
                Tables\Columns\TextColumn::make('student_id'),
                Tables\Columns\BadgeColumn::make('account_type'),
                Tables\Columns\TextColumn::make('plan.name'),
                Tables\Columns\TextColumn::make('department.name'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'suspended',
                        'warning' => 'expired',
                    ]),
                Tables\Columns\BooleanColumn::make('is_online'),
                Tables\Columns\TextColumn::make('balance')
                    ->money('USD', true),
                Tables\Columns\TextColumn::make('data_used_formatted')
                    ->label('Total Data Used'),
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                        'expired' => 'Expired',
                        'disabled' => 'Disabled',
                    ]),
                Tables\Filters\SelectFilter::make('account_type')
                    ->options([
                        'student' => 'Student',
                        'staff' => 'Staff',
                        'guest' => 'Guest',
                    ]),
                Tables\Filters\SelectFilter::make('plan_id')
                    ->relationship('plan', 'name'),
                Tables\Filters\SelectFilter::make('department_id')
                    ->relationship('department', 'name'),
                Tables\Filters\TernaryFilter::make('is_online'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRadiusAccounts::route('/'),
            'create' => Pages\CreateRadiusAccount::route('/create'),
            'edit' => Pages\EditRadiusAccount::route('/{record}/edit'),
        ];
    }
}
