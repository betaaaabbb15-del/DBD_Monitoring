<?php

namespace App\Filament\Widgets;

use App\Models\KasusDbd;
use Filament\Widgets\ChartWidget;

class StatistikKasus extends ChartWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Kasus per Jenis Kelamin';

    protected function getData(): array
    {
        $totalLk = (int) KasusDbd::sum('laki_laki');
        $totalPr = (int) KasusDbd::sum('perempuan');

        return [
            'datasets' => [
                [
                    'data'            => [$totalLk, $totalPr],
                    'backgroundColor' => ['#3b82f6', '#ec4899'],
                    'borderWidth'     => 0,
                ],
            ],
            'labels' => ['Laki-laki', 'Perempuan'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        $total = (int) KasusDbd::sum('laki_laki') + (int) KasusDbd::sum('perempuan');

        return [
            'cutout'  => '60%',
            'plugins' => [
                'legend' => ['position' => 'bottom'],
                'title'  => [
                    'display' => true,
                    'text'    => 'Total Kasus: ' . $total,
                    'font'    => ['size' => 14],
                ],
            ],
        ];
    }
}
