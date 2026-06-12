<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puskesmas extends Model
{
    protected $fillable = [
        'kecamatan_id',
        'nama_puskesmas',
        'alamat',
        'jumlah_penduduk_wilayah',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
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

        if ($this->jumlah_penduduk_wilayah == 0) return 0;

        return ($totalKasus / $this->jumlah_penduduk_wilayah) * 100000;
    }
}
