<?php

namespace App\Filament\Widgets;

use App\Models\Puskesmas;
use Filament\Widgets\ChartWidget;

class PendudukPuskesmas extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Jumlah Penduduk Wilayah Kerja Puskesmas';

    protected function getData(): array
    {
        $data = Puskesmas::with('kecamatan')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Penduduk',
                    'data'  => $data->pluck('jumlah_penduduk_wilayah')->toArray(),
                    'backgroundColor' => '#6366f1',
                ],
            ],
            'labels' => $data->map(fn ($p) => $p->nama_puskesmas)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
