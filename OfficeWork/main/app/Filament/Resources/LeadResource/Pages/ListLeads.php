<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Filament\Resources\LeadResource;
use Filament\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListLeads extends ListRecords
{
    use ExposesTableToWidgets;
    protected static string $resource = LeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

//    protected function getHeaderWidgets(): array
//    {
//        return [
//          LeadResource\Widgets\LeadStats::class
//        ];
//    }
}
