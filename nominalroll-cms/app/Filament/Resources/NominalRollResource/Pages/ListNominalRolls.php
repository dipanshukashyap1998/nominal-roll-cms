<?php

namespace App\Filament\Resources\NominalRollResource\Pages;

use App\Filament\Resources\NominalRollResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action as FilamentAction;

class ListNominalRolls extends ListRecords
{
    protected static string $resource = NominalRollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
