<?php

namespace App\Filament\Resources\Puskesmas\Pages;

use App\Filament\Resources\Puskesmas\PuskesmasResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePuskesmas extends CreateRecord
{
    protected static string $resource = PuskesmasResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
