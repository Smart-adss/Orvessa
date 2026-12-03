<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?string $recordTitleAttribute = 'name_en';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Basics')->schema([
                Select::make('category_id')->relationship('category', 'name_en')->searchable()->preload(),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                TextInput::make('sku')->required()->unique(ignoreRecord: true),
                TextInput::make('name_en')->required(),
                TextInput::make('name_ar')->required(),
                Textarea::make('description_en')->rows(4),
                Textarea::make('description_ar')->rows(4),
                TextInput::make('care_en'),
                TextInput::make('care_ar'),
                TextInput::make('price')->numeric()->required()->prefix('EGP'),
                TextInput::make('compare_at_price')->numeric()->prefix('EGP'),
                Toggle::make('is_featured'),
                Toggle::make('is_new'),
                Toggle::make('is_active')->default(true),
                TextInput::make('sort_order')->numeric()->default(0),
            ])->columns(2),
            Section::make('SEO')->schema([
                TextInput::make('meta_title_en'),
                TextInput::make('meta_title_ar'),
                Textarea::make('meta_description_en'),
                Textarea::make('meta_description_ar'),
            ])->columns(2)->collapsed(),
            Section::make('Images')->schema([
                Repeater::make('images')
                    ->relationship()
                    ->schema([
                        FileUpload::make('path')->disk('public')->directory('products')->image()->required(),
                        TextInput::make('alt_en'),
                        TextInput::make('alt_ar'),
                        TextInput::make('sort_order')->numeric()->default(0),
                        Toggle::make('is_primary'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]),
            Section::make('Variants')->schema([
                Repeater::make('variants')
                    ->relationship()
                    ->schema([
                        TextInput::make('sku')->required(),
                        TextInput::make('color_en'),
                        TextInput::make('color_ar'),
                        TextInput::make('color_hex')->placeholder('#302A24'),
                        TextInput::make('size'),
                        TextInput::make('stock')->numeric()->default(0),
                        TextInput::make('price_override')->numeric(),
                        Toggle::make('is_active')->default(true),
                    ])
                    ->columns(4)
                    ->collapsible(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')->searchable(),
                TextColumn::make('name_en')->searchable()->sortable(),
                TextColumn::make('category.name_en')->label('Category'),
                TextColumn::make('price')->money('EGP'),
                IconColumn::make('is_featured')->boolean(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
