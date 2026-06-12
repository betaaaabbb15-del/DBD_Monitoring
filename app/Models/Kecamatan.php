<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $fillable = [
        'nama_kecamatan',
        'kode_kecamatan',
        'jumlah_penduduk',
        'geojson',
    ];

    public function puskesmas()
    {
        return $this->hasMany(Puskesmas::class);
    }

    public function kasusDbd()
    {
        return $this->hasMany(KasusDbd::class);
    }

    public function hitungIR(int $bulan, int $tahun): float
    {
        $totalKasus = $this->kasusDbd()
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('total_kasus');

        if ($this->jumlah_penduduk == 0) return 0;

        return ($totalKasus / $this->jumlah_penduduk) * 100000;
    }
}
