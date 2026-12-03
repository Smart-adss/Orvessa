<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Commerce';

    protected static ?string $recordTitleAttribute = 'number';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Order')->schema([
                TextInput::make('number')->disabled(),
                Select::make('status')->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'shipped' => 'Shipped',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ])->required(),
                TextInput::make('payment_method')->disabled(),
                TextInput::make('promo_code')->disabled(),
                TextInput::make('subtotal')->numeric()->prefix('EGP')->disabled(),
                TextInput::make('discount')->numeric()->prefix('EGP')->disabled(),
                TextInput::make('shipping_fee')->numeric()->prefix('EGP')->disabled(),
                TextInput::make('total')->numeric()->prefix('EGP')->disabled(),
            ])->columns(2),
            Section::make('Customer')->schema([
                TextInput::make('customer_name')->required(),
                TextInput::make('customer_email')->email()->required(),
                TextInput::make('customer_phone')->required(),
                TextInput::make('governorate')->required(),
                TextInput::make('city')->required(),
                TextInput::make('address_line')->required(),
                TextInput::make('building'),
                TextInput::make('apartment'),
                TextInput::make('postal_code'),
                Textarea::make('notes'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('customer_name')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('total')->money('EGP'),
                TextColumn::make('governorate'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'shipped' => 'Shipped',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
