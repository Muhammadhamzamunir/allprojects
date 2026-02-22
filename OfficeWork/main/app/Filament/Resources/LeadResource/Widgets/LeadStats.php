<?php

namespace App\Filament\Resources\LeadResource\Widgets;

use App\Models\Admin\Lead;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LeadStats extends BaseWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make('Total leads', Lead::count()),
            Stat::make('Confirmed', Lead::where('status', 'confirmed')->count()),
            Stat::make('Cancelled', Lead::where('status', 'cancelled')->count()),
        ];
    }
}
