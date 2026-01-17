<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            Section::make('Detalles del cupón')
                ->schema([
                    TextInput::make('code')
                        ->label('Código')
                        ->required()
                        ->unique(ignoreRecord: true),

                    TextInput::make('discount_amount')
                        ->label('Descuento fijo (S/)')
                        ->numeric()
                        ->default(0),

                    TextInput::make('discount_percent')
                        ->label('Descuento %')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->maxValue(100),

                    DatePicker::make('expires_at')
                        ->label('Expira el')
                        ->required(),

                    Toggle::make('active')
                        ->label('Activo')
                        ->default(true),
                ]),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('code')
                ->label('Código')
                ->searchable(),

            TextColumn::make('discount_amount')
                ->label('Descuento fijo')
                ->money('PEN', true),

            TextColumn::make('discount_percent')
                ->label('Descuento %')
                ->sortable(),

            TextColumn::make('expires_at')
                ->date()
                ->label('Expira'),

            IconColumn::make('active')
                ->boolean()
                ->label('Activo'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
}

    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}