<?php

namespace App\Filament\Widgets;

use App\Models\Kecamatan;
use Filament\Widgets\ChartWidget;

class PopulasiKecamatan extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Jumlah Penduduk per Kecamatan';

    protected function getData(): array
    {
        $data = Kecamatan::all();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Penduduk',
                    'data'  => $data->pluck('jumlah_penduduk')->toArray(),
                    'backgroundColor' => '#6366f1',
                ],
            ],
            'labels' => $data->pluck('nama_kecamatan')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
