<?php

namespace App\Filament\SuperAdmin\Resources\TeamResource\Pages;

use App\Filament\SuperAdmin\Resources\TeamResource;
use Filament\Resources\Pages\ListRecords;

class ListTeams extends ListRecords
{
    protected static string $resource = TeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}
