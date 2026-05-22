<?php

namespace App\Filament\Resources\EducationArticleResource\Pages;

use App\Filament\Resources\EducationArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEducationArticles extends ListRecords
{
    protected static string $resource = EducationArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
