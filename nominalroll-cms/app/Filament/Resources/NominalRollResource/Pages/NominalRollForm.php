<?php

namespace App\Filament\Resources\NominalRollResource\Pages;

use App\Filament\Resources\NominalRollResource;
use Filament\Resources\Pages\Page;

class NominalRollForm extends Page
{
    protected static string $resource = NominalRollResource::class;

    protected static string $view = 'filament.resources.nominal-roll-resource.pages.nominal-roll-form';
}
