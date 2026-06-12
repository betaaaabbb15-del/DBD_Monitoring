<?php

namespace App\Filament\Resources\KasusDbds\Pages;

use App\Filament\Resources\KasusDbds\KasusDbdResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKasusDbd extends CreateRecord
{
    protected static string $resource = KasusDbdResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
