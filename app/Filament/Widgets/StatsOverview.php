<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();

        return [
            Stat::make('إجمالي الأقسام', Category::count())
                ->description('الأقسام المتاحة في المتجر')
                ->descriptionIcon('heroicon-m-tag')
                ->color('primary'),

            Stat::make('إجمالي المنتجات', Product::count())
                ->description('منخفضة المخزون (≤ 5): ' . Product::where('quantity', '<=', 5)->count())
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('الطلبات', Order::count())
                ->description("قيد الانتظار: {$pendingOrders}")
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color($pendingOrders > 0 ? 'warning' : 'success'),

            Stat::make('إجمالي المبيعات', '$' . number_format((float) $totalSales, 2))
                ->description('باستثناء الطلبات الملغاة')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}