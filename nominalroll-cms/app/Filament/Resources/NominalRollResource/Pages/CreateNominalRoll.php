<?php

namespace App\Filament\Resources\NominalRollResource\Pages;

use App\Filament\Resources\NominalRollResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNominalRoll extends CreateRecord
{
    protected static string $resource = NominalRollResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
