<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\{
    Section,
    Select,
    Textarea,
    TextInput
};
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Órdenes';

    /* =========================================================
     | FORM
     |=========================================================*/
    public static function form(Form $form): Form
    {
        return $form->schema([

            Section::make('Datos del Cliente')
                ->schema([
                    TextInput::make('user_name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('user_phone')
                        ->label('Teléfono')
                        ->required()
                        ->maxLength(20),

                    Textarea::make('user_address')
                        ->label('Dirección')
                        ->required()
                        ->maxLength(255),
                ]),

            Section::make('Estado de la Orden')
                ->schema([
                    Select::make('payment_method')
                        ->label('Método de pago')
                        ->options([
                            'cash' => 'Efectivo',
                            'yape' => 'Yape',
                            'plin' => 'Plin',
                            'card' => 'Tarjeta',
                        ])
                        ->required(),

                    Select::make('status')
                        ->label('Estado')
                        ->options([
                            'pending' => 'Pendiente',
                            'paid' => 'Pagado',
                            'cancelled' => 'Cancelado',
                        ])
                        ->required(),
                ]),

            Section::make('Totales (solo lectura)')
                ->schema([
                    TextInput::make('subtotal')
                        ->label('Subtotal')
                        ->numeric()
                        ->disabled(),

                    TextInput::make('discount')
                        ->label('Descuento')
                        ->numeric()
                        ->disabled(),

                    TextInput::make('commission_total')
                        ->label('Comisión total')
                        ->numeric()
                        ->disabled(),

                    TextInput::make('total')
                        ->label('Total pagado')
                        ->numeric()
                        ->disabled(),
                ])
                ->columns(2),
        ]);
    }

    /* =========================================================
     | TABLE
     |=========================================================*/
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),

                TextColumn::make('user_name')
                    ->label('Cliente')
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Pago'),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('PEN'),

                TextColumn::make('commission_total')
                    ->label('Comisión')
                    ->money('PEN'),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('PEN')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->status !== 'paid'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => Auth::user()->hasAnyRole(['admin', 'gerente'])),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /* =========================================================
     | PAGES
     |=========================================================*/
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
           
        ];
    }

    /* =========================================================
     | PERMISOS
     |=========================================================*/
    public static function canViewAny(): bool
    {
        return Auth::user()->hasAnyRole(['admin', 'gerente', 'cajero']);
    }
}