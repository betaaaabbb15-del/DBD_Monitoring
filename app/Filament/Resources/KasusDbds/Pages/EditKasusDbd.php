<?php

namespace App\Filament\Resources\KasusDbds\Pages;

use App\Filament\Resources\KasusDbds\KasusDbdResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKasusDbd extends EditRecord
{
    protected static string $resource = KasusDbdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
