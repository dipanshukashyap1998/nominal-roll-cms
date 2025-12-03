<?php

namespace App\Filament\Resources\NominalRollResource\Pages;

use App\Filament\Resources\NominalRollResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNominalRoll extends EditRecord
{
    protected static string $resource = NominalRollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }

}
