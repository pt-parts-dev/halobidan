<?php

namespace App\Filament\Resources\AntenatalVisitResource\Pages;

use App\Filament\Resources\AntenatalVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAntenatalVisits extends ListRecords
{
    protected static string $resource = AntenatalVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
