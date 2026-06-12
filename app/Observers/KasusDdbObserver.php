<?php

namespace App\Observers;

use App\Models\KasusDbd;
use App\Models\User;
use App\Notifications\IRTinggiNotification;

class KasusDdbObserver
{
    public function created(KasusDbd $kasusDbd): void
    {
        $this->cekDanKirimNotifikasi($kasusDbd);
    }

    public function updated(KasusDbd $kasusDbd): void
    {
        $this->cekDanKirimNotifikasi($kasusDbd);
    }

    private function cekDanKirimNotifikasi(KasusDbd $kasus): void
    {
        $kecamatan = $kasus->kecamatan;
        $ir = $kecamatan->hitungIR(
            $kasus->tanggal->month,
            $kasus->tanggal->year
        );

        if ($ir <= 1) return;

        $level = $ir >= 3 ? 'bahaya' : 'warning';

        foreach (User::all() as $user) {
            $user->notify(new IRTinggiNotification(
                namaKecamatan: $kecamatan->nama_kecamatan,
                irValue: $ir,
                level: $level,
            ));
        }
    }
}
