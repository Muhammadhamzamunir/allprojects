<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Admin\Feedback;
use App\Models\Admin\Lead;
use App\Models\Tenant;
use Filament\Forms\Components\Grid;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New', Lead::where('status', 'new')->count())
                ->description('New leads')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([1, 3, 2, 6, 4, 0, 10]),
            Stat::make('Demo', Lead::whereIn('status', ['demo booked', 'demo completed'])->count())
                ->description('Leads in demo')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([1, 3, 2,6,4,0, 10]),
            Stat::make('New Trails', 0)
                ->description('New businesses from Leads')
                ->descriptionIcon('heroicon-m-arrow-trending-down', IconPosition::Before)
                ->chart([1, 3, 5, 10]),
            Stat::make('New Subscriptions', 0)
                ->description('New users feedbacks')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([1, 3,10,0, 5, 10]),
            Stat::make('Upgrades', 0)
                ->description('New businesses from Leads')
                ->descriptionIcon('heroicon-m-arrow-trending-down', IconPosition::Before)
                ->chart([1, 3, 5, 10]),
            Stat::make('Downgrades', 0)
                ->description('New businesses from Leads')
                ->descriptionIcon('heroicon-m-arrow-trending-down', IconPosition::Before)
                ->chart([1, 3, 5, 10]),
            Stat::make('Total Users', Tenant::count())
                ->description('New leads from Demo requests')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([1, 3, 2,6,4,0, 10]),
            Stat::make('Churn Customers', 0)
                ->description('New users feedbacks')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->chart([1, 3,10,0, 5, 10]),
        ];
    }

    /**
     * @return int
     */
    public function getColumns(): int
    {
        return 4;
    }
}
