<?php

namespace App\Filament\Pages;

use App\Models\KasusDbd;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class PetaDbd extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;
    protected static ?string $navigationLabel = 'Peta DBD';
    protected static ?string $title = 'Peta Sebaran DBD';
    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.peta-dbd';

    public function getViewData(): array
    {
        $tahunList = KasusDbd::selectRaw('EXTRACT(YEAR FROM tanggal) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->toArray();

        if (empty($tahunList)) {
            $tahunList = [now()->year];
        }

        return ['tahunList' => $tahunList];
    }
}
