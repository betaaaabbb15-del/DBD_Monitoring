<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasusDbd extends Model
{
    protected $table = 'kasus_dbd';

    protected $fillable = [
        'kecamatan_id',
        'puskesmas_id',
        'tanggal',
        'laki_laki',
        'perempuan',
        'total_kasus',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            $model->total_kasus = $model->laki_laki + $model->perempuan;
        });
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
