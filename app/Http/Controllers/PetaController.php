<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('n');
        $tahun = $request->tahun ?? date('Y');

        $kecamatans = Kecamatan::with(['kasusDbd' => function ($q) use ($bulan, $tahun) {
            $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        }])->get();

        $features = $kecamatans->map(function ($kec) {
            $laki      = $kec->kasusDbd->sum('laki_laki');
            $perempuan = $kec->kasusDbd->sum('perempuan');
            $total     = $laki + $perempuan;
            $ir        = $kec->jumlah_penduduk > 0
                ? ($total / $kec->jumlah_penduduk) * 100000
                : 0;

            $geojson = json_decode($kec->geojson, true) ?? [
                'type' => 'Feature',
                'geometry' => null,
            ];

            $geojson['properties'] = [
                'nama_kecamatan' => $kec->nama_kecamatan,
                'laki_laki'      => $laki,
                'perempuan'      => $perempuan,
                'total_kasus'    => $total,
                'ir'             => round($ir, 2),
            ];

            return $geojson;
        });

        return response()->json([
            'type'     => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
