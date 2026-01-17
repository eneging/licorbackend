<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\{
    FileUpload,
    Section,
    Select,
    Textarea,
    TextInput,
    Toggle
};
use Filament\Tables\Columns\{
    ImageColumn,
    TextColumn
};
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Columns\Column;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    /**
     * Query optimizada (ventas + categoría)
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('category')
            ->withSum('orderItems', 'quantity');
    }

    /**
     * FORMULARIO
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Información del producto')
                ->schema([

                    TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            if (! $get('slug')) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Textarea::make('description')
                        ->label('Descripción')
                        ->rows(3)
                        ->maxLength(500),

                    TextInput::make('price')
                        ->label('Precio (S/)')
                        ->numeric()
                        ->required(),

                    TextInput::make('commission')
                        ->label('Comisión por unidad (S/)')
                        ->numeric()
                        ->required(),

                    TextInput::make('stock')
                        ->label('Stock')
                        ->numeric()
                        ->required(),

                    Select::make('category_id')
                        ->label('Categoría')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->required(),

                    Toggle::make('is_offer')
                        ->label('¿Es oferta?'),

                    Toggle::make('is_active')
                        ->label('Activo')
                        ->default(true),

                    FileUpload::make('image_url')
                        ->label('Imagen')
                        ->image()
                        ->disk('public')
                        ->directory('products')
                        ->visibility('public')
                        ->imagePreviewHeight('120')
                        ->maxSize(2048),
                ]),
        ]);
    }

    /**
     * TABLA
     */
    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                ExportAction::make('export')
                    ->label('Exportar a Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withColumns([
                                Column::make('name')->heading('Producto'),
                                Column::make('category.name')->heading('Categoría'),
                                Column::make('price')->heading('Precio (S/)'),
                                Column::make('commission')->heading('Comisión unidad (S/)'),
                                Column::make('stock')->heading('Stock'),

                                Column::make('orderItems_sum_quantity')
                                    ->heading('Cantidad vendida'),

                                Column::make('commission_calculated')
                                    ->heading('Comisión total (S/)')
                                    ->getStateUsing(fn ($record) =>
                                        $record->orderItems->sum('commission_subtotal')
                                    ),
                            ])
                            ->withFilename('productos-comisiones-' . now()->format('Y-m-d')),
                    ]),
            ])
            ->columns([
                ImageColumn::make('image_url')
                    ->label('Imagen')
                    ->circular()
                    ->size(40),

                TextColumn::make('name')
                    ->label('Producto')
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                TextColumn::make('price')
                    ->label('Precio')
                    ->money('PEN')
                    ->sortable(),

                TextColumn::make('commission')
                    ->label('Comisión')
                    ->money('PEN'),

                TextColumn::make('stock')
                    ->label('Stock')
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (bool $state) => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state) => $state ? 'Activo' : 'Inactivo'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultPaginationPageOption(15);
    }

    public static function getRelations(): array
    {
        return [];
    }

    /**
     * PÁGINAS
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}