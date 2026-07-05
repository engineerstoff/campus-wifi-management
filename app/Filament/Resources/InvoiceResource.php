<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\Card;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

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
                        Forms\Components\TextInput::make('invoice_number')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('radius_account_id')
                            ->relationship('radiusAccount', 'username')
                            ->required()
                            ->searchable(),
                        Forms\Components\Select::make('plan_id')
                            ->relationship('plan', 'name'),
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('tax')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('total')
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('paid_amount')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'partial' => 'Partial',
                                'cancelled' => 'Cancelled',
                                'overdue' => 'Overdue',
                            ]),
                        Forms\Components\DatePicker::make('issue_date'),
                        Forms\Components\DatePicker::make('due_date'),
                        Forms\Components\DatePicker::make('paid_at'),
                        Forms\Components\Textarea::make('notes')
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('radiusAccount.username'),
                Tables\Columns\TextColumn::make('plan.name'),
                Tables\Columns\TextColumn::make('amount')
                    ->money('USD', true),
                Tables\Columns\TextColumn::make('tax')
                    ->money('USD', true),
                Tables\Columns\TextColumn::make('total')
                    ->money('USD', true),
                Tables\Columns\TextColumn::make('paid_amount')
                    ->money('USD', true),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'primary' => 'partial',
                        'danger' => ['cancelled', 'overdue'],
                    ]),
                Tables\Columns\TextColumn::make('due_date')
                    ->date(),
                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'partial' => 'Partial',
                        'cancelled' => 'Cancelled',
                        'overdue' => 'Overdue',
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
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
