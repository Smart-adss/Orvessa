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
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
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
            Section::make('Gallery')->description('Upload product images from admin. First primary image is used on cards.')->schema([
                Repeater::make('images')
                    ->relationship()
                    ->schema([
                        FileUpload::make('path')
                            ->label('Image')
                            ->disk('public')
                            ->directory('products')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('180')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                            ->required(),
                        TextInput::make('alt_en')->label('Alt (EN)'),
                        TextInput::make('alt_ar')->label('Alt (AR)'),
                        TextInput::make('sort_order')->numeric()->default(0),
                        Toggle::make('is_primary')->label('Primary'),
                    ])
                    ->orderColumn('sort_order')
                    ->reorderable()
                    ->collapsible()
                    ->columns(2)
                    ->defaultItems(1),
            ]),
            Section::make('Variants')->schema([
                Repeater::make('variants')
                    ->relationship()
                    ->schema([
                        TextInput::make('sku')->required(),
                        TextInput::make('color_en'),
                        TextInput::make('color_ar'),
                        TextInput::make('color_hex')->placeholder('#302A24'),
                        FileUpload::make('image_path')
                            ->label('Swatch image')
                            ->disk('public')
                            ->directory('variants')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('80')
                            ->maxSize(2048),
                        TextInput::make('size'),
                        TextInput::make('stock')->numeric()->default(0),
                        TextInput::make('price_override')->numeric(),
                        Toggle::make('is_active')->default(true),
                    ])
                    ->columns(3)
                    ->collapsible()
                    ->defaultItems(1),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images.path')
                    ->label('Image')
                    ->disk('public')
                    ->circular(false)
                    ->height(48)
                    ->getStateUsing(fn (Product $record) => $record->primaryImage()?->path),
                TextColumn::make('sku')->searchable(),
                TextColumn::make('name_en')->searchable()->sortable(),
                TextColumn::make('category.name_en')->label('Category'),
                TextColumn::make('price')->money('EGP'),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->getStateUsing(fn (Product $record) => $record->variants()->sum('stock')),
                IconColumn::make('is_featured')->boolean(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
                Filter::make('low_stock')
                    ->label('Low stock (< 5)')
                    ->query(fn (Builder $query) => $query->whereHas('variants', fn (Builder $q) => $q->where('stock', '<', 5))),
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
