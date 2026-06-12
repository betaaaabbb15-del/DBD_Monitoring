<?php

namespace App\Filament\Widgets;

use App\Models\KasusDbd;
use Filament\Widgets\ChartWidget;

class KasusPerPuskesmas extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Kasus DBD per Puskesmas';

    protected function getData(): array
    {
        $data = KasusDbd::selectRaw('
            puskesmas_id,
            SUM(laki_laki) as total_lk,
            SUM(perempuan) as total_pr,
            SUM(total_kasus) as total
        ')->groupBy('puskesmas_id')
          ->with('puskesmas')
          ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Laki-laki',
                    'data'  => $data->pluck('total_lk')->toArray(),
                    'backgroundColor' => '#3b82f6',
                ],
                [
                    'label' => 'Perempuan',
                    'data'  => $data->pluck('total_pr')->toArray(),
                    'backgroundColor' => '#ec4899',
                ],
            ],
            'labels' => $data->pluck('puskesmas.nama_puskesmas')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
