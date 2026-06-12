<?php

namespace App\Filament\Widgets;

use App\Models\KasusDbd;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PertumbuhanTahunan extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Pertumbuhan Kasus Bulanan';

    // Sesuaikan dengan tahun yang ada di database
    public ?string $filter = '2024';

    private function yearExpr(): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%Y', tanggal) AS INTEGER)"
            : 'EXTRACT(YEAR FROM tanggal)';
    }

    private function monthExpr(): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', tanggal) AS INTEGER)"
            : 'EXTRACT(MONTH FROM tanggal)';
    }

    protected function getData(): array
    {
        $tahun = $this->filter;

        $monthExpr = $this->monthExpr();

        $data = KasusDbd::selectRaw("$monthExpr as bulan, SUM(total_kasus) as total")
            ->whereYear('tanggal', $tahun)
            ->groupByRaw($monthExpr)
            ->orderByRaw($monthExpr)
            ->get()
            ->keyBy('bulan');

        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $values = collect(range(1, 12))
            ->map(fn ($m) => $data->get($m)?->total ?? 0)
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => "Total Kasus $tahun",
                    'data' => $values,
                    'borderColor' => '#f59e0b',
                    'fill' => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getFilters(): ?array
    {
        $yearExpr = $this->yearExpr();

        $years = KasusDbd::selectRaw("$yearExpr as tahun")
            ->groupByRaw($yearExpr)
            ->orderByRaw("$yearExpr DESC")
            ->pluck('tahun')
            ->toArray();

        return array_combine($years, $years);
    }

    protected function getType(): string
    {
        return 'line';
    }
}