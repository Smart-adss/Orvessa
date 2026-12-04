<?php

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProducts extends TableWidget
{
    protected static ?string $heading = 'Low stock variants';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ProductVariant::query()
                    ->with('product')
                    ->where('is_active', true)
                    ->where('stock', '<', 5)
                    ->orderBy('stock')
            )
            ->columns([
                TextColumn::make('sku'),
                TextColumn::make('product.name_en')->label('Product'),
                TextColumn::make('color_en')->label('Color'),
                TextColumn::make('size'),
                TextColumn::make('stock')->badge()->color(fn ($state) => $state <= 0 ? 'danger' : 'warning'),
            ])
            ->paginated([5, 10]);
    }
}
