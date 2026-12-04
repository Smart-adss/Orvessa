<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\ProductVariant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayOrders = Order::query()->whereDate('created_at', today())->count();
        $todayRevenue = (float) Order::query()
            ->whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
        $pending = Order::query()->where('status', 'pending')->count();
        $lowStock = ProductVariant::query()->where('is_active', true)->where('stock', '<', 5)->count();

        return [
            Stat::make('Orders today', (string) $todayOrders)
                ->description('Placed today')
                ->color('primary'),
            Stat::make('Revenue today', number_format($todayRevenue, 0).' EGP')
                ->description('Excluding cancelled')
                ->color('success'),
            Stat::make('Pending orders', (string) $pending)
                ->description('Awaiting confirmation')
                ->color('warning'),
            Stat::make('Low stock SKUs', (string) $lowStock)
                ->description('Variants under 5 units')
                ->color('danger'),
        ];
    }
}
