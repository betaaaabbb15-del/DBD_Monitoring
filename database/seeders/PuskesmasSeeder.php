<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder: Puskesmas Kabupaten Sleman
 * Sumber : Dinas Dukcapil Kab. Sleman Semester 2 Tahun 2024
 * Dibuat : 2026-06-03 12:13:05
 * Total  : 25 puskesmas
 *
 * Tabel: puskesmas
 *   id | kecamatan_id | nama_puskesmas | jumlah_penduduk_wilayah | alamat | timestamps
 *
 * Jalankan SETELAH KecamatanSlemanSeeder.
 */
class PuskesmasSeeder extends Seeder
{
    public function run(): void
    {
        $puskesmas = [
            [
                'kecamatan'               => 'Kalasan',
                'nama_puskesmas'           => 'Puskesmas Kalasan',
                'jumlah_penduduk_wilayah'  => 87864,
            ],            [
                'kecamatan'               => 'Sleman',
                'nama_puskesmas'           => 'Puskesmas Sleman',
                'jumlah_penduduk_wilayah'  => 72965,
            ],            [
                'kecamatan'               => 'Berbah',
                'nama_puskesmas'           => 'Puskesmas Berbah',
                'jumlah_penduduk_wilayah'  => 58265,
            ],            [
                'kecamatan'               => 'Prambanan',
                'nama_puskesmas'           => 'Puskesmas Prambanan',
                'jumlah_penduduk_wilayah'  => 55740,
            ],            [
                'kecamatan'               => 'Ngaglik',
                'nama_puskesmas'           => 'Puskesmas Ngaglik I',
                'jumlah_penduduk_wilayah'  => 54459,
            ],            [
                'kecamatan'               => 'Mlati',
                'nama_puskesmas'           => 'Puskesmas Mlati I',
                'jumlah_penduduk_wilayah'  => 54216,
            ],            [
                'kecamatan'               => 'Gamping',
                'nama_puskesmas'           => 'Puskesmas Gamping II',
                'jumlah_penduduk_wilayah'  => 53875,
            ],            [
                'kecamatan'               => 'Seyegan',
                'nama_puskesmas'           => 'Puskesmas Seyegan',
                'jumlah_penduduk_wilayah'  => 53203,
            ],            [
                'kecamatan'               => 'Ngaglik',
                'nama_puskesmas'           => 'Puskesmas Ngaglik II',
                'jumlah_penduduk_wilayah'  => 49881,
            ],            [
                'kecamatan'               => 'Depok',
                'nama_puskesmas'           => 'Puskesmas Depok II',
                'jumlah_penduduk_wilayah'  => 44495,
            ],            [
                'kecamatan'               => 'Depok',
                'nama_puskesmas'           => 'Puskesmas Depok III',
                'jumlah_penduduk_wilayah'  => 44657,
            ],            [
                'kecamatan'               => 'Gamping',
                'nama_puskesmas'           => 'Puskesmas Gamping I',
                'jumlah_penduduk_wilayah'  => 43533,
            ],            [
                'kecamatan'               => 'Mlati',
                'nama_puskesmas'           => 'Puskesmas Mlati II',
                'jumlah_penduduk_wilayah'  => 41872,
            ],            [
                'kecamatan'               => 'Ngemplak',
                'nama_puskesmas'           => 'Puskesmas Ngemplak II',
                'jumlah_penduduk_wilayah'  => 40803,
            ],            [
                'kecamatan'               => 'Pakem',
                'nama_puskesmas'           => 'Puskesmas Pakem',
                'jumlah_penduduk_wilayah'  => 39568,
            ],            [
                'kecamatan'               => 'Turi',
                'nama_puskesmas'           => 'Puskesmas Turi',
                'jumlah_penduduk_wilayah'  => 38732,
            ],            [
                'kecamatan'               => 'Depok',
                'nama_puskesmas'           => 'Puskesmas Depok I',
                'jumlah_penduduk_wilayah'  => 37959,
            ],            [
                'kecamatan'               => 'Godean',
                'nama_puskesmas'           => 'Puskesmas Godean II',
                'jumlah_penduduk_wilayah'  => 36890,
            ],            [
                'kecamatan'               => 'Godean',
                'nama_puskesmas'           => 'Puskesmas Godean I',
                'jumlah_penduduk_wilayah'  => 35714,
            ],            [
                'kecamatan'               => 'Moyudan',
                'nama_puskesmas'           => 'Puskesmas Moyudan',
                'jumlah_penduduk_wilayah'  => 33981,
            ],            [
                'kecamatan'               => 'Minggir',
                'nama_puskesmas'           => 'Puskesmas Minggir',
                'jumlah_penduduk_wilayah'  => 32747,
            ],            [
                'kecamatan'               => 'Cangkringan',
                'nama_puskesmas'           => 'Puskesmas Cangkringan',
                'jumlah_penduduk_wilayah'  => 32605,
            ],            [
                'kecamatan'               => 'Tempel',
                'nama_puskesmas'           => 'Puskesmas Tempel I',
                'jumlah_penduduk_wilayah'  => 31286,
            ],            [
                'kecamatan'               => 'Ngemplak',
                'nama_puskesmas'           => 'Puskesmas Ngemplak I',
                'jumlah_penduduk_wilayah'  => 25971,
            ],            [
                'kecamatan'               => 'Tempel',
                'nama_puskesmas'           => 'Puskesmas Tempel II',
                'jumlah_penduduk_wilayah'  => 24290,
            ],
        ];

        $kecamatanMap = DB::table('kecamatans')
            ->whereIn('nama_kecamatan', array_unique(array_column($puskesmas, 'kecamatan')))
            ->pluck('id', 'nama_kecamatan');

        $rows    = [];
        $missing = [];

        foreach ($puskesmas as $p) {
            $kecamatanId = $kecamatanMap[$p['kecamatan']] ?? null;
            if (! $kecamatanId) {
                $missing[] = $p['kecamatan'];
                continue;
            }
            $rows[] = [
                'kecamatan_id'            => $kecamatanId,
                'nama_puskesmas'          => $p['nama_puskesmas'],
                'jumlah_penduduk_wilayah' => $p['jumlah_penduduk_wilayah'],
                'alamat'                  => null,
                'created_at'              => now(),
                'updated_at'              => now(),
            ];
        }

        if ($missing) {
            $this->command->warn('⚠️  Kecamatan tidak ditemukan: ' . implode(', ', array_unique($missing)));
        }

        DB::table('puskesmas')->upsert(
            $rows,
            ['nama_puskesmas'],
            ['kecamatan_id', 'jumlah_penduduk_wilayah', 'alamat', 'updated_at']
        );

        $this->command->info('✅  PuskesmasSeeder: ' . count($rows) . ' puskesmas di-seed.');
    }
}
