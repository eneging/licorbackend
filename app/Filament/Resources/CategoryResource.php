<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\{
    Section,
    TextInput,
    Textarea,
    Toggle,
    FileUpload
};
use Filament\Tables\Columns\{
    TextColumn,
    ImageColumn
};
use Illuminate\Support\Str;
use Filament\Tables;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Categorías';

    /* ================================
       FORM
    ================================= */

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Información de la categoría')
                ->schema([

                    TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255)
                        ->reactive()
                        ->afterStateUpdated(fn ($state, callable $set) =>
                            $set('slug', Str::slug($state))
                        ),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Textarea::make('description')
                        ->label('Descripción')
                        ->rows(3)
                        ->columnSpanFull(),

                    FileUpload::make('image_url')
                        ->label('Imagen')
                        ->image()
                        ->directory('categories')
                        ->disk('public')
                        ->visibility('public')
                        ->imagePreviewHeight('120'),

                    Toggle::make('is_active')
                        ->label('Activo')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }

    /* ================================
       TABLE
    ================================= */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('image_url')
                    ->label('Imagen')
                    ->circular()
                    ->size(40),

                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->toggleable(),

                TextColumn::make('products_count')
                    ->label('Productos')
                    ->counts('products'),

                TextColumn::make('is_active')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (bool $state) => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state) => $state ? 'Activo' : 'Inactivo'),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    /* ================================
       PAGES
    ================================= */

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit'   => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}