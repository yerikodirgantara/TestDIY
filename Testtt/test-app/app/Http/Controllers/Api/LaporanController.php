<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Presensi;

class LaporanController extends Controller
{
   public function sortingGelar()
    {
        $pegawai = Pegawai::orderByRaw("
            FIELD(gelar,'D3','S1','S2')
        ")->get();

        return response()->json($pegawai);
    }

    public function potongan()
    {
        $presensi = Presensi::with('pegawai')->get();

        $data = $presensi->map(function ($item) {

            $potongan = 0;

            if ($item->status_hadir == 'alpa') {
                $potongan += 100000;
            }

            $potongan += $item->terlambat_menit * 2000;

            return [
                'pegawai' => $item->pegawai->nama,
                'potongan' => $potongan
            ];
        });

        return response()->json($data);
    }

    public function lembur()
    {
        $presensi = Presensi::with('pegawai')->get();

        $data = $presensi->map(function ($item) {

            return [
                'pegawai' => $item->pegawai->nama,
                'lembur' => $item->lembur_menit * 1000
            ];
        });

        return response()->json($data);
    }

   public function gajiBersih()
    {
        $presensi = Presensi::with(
            'pegawai.jabatan'
        )->get();

        $data = $presensi->map(function ($item) {

            $gajiPokok =
                $item->pegawai->jabatan->gaji_pokok;

            $potongan = 0;

            if ($item->status_hadir == 'alpa') {
                $potongan += 100000;
            }

            $potongan +=
                $item->terlambat_menit * 2000;

            $lembur =
                $item->lembur_menit * 1000;

            $gajiBersih =
                $gajiPokok
                - $potongan
                + $lembur;

            return [
                'pegawai' =>
                    $item->pegawai->nama,

                'gaji_pokok' =>
                    $gajiPokok,

                'potongan' =>
                    $potongan,

                'lembur' =>
                    $lembur,

                'gaji_bersih' =>
                    $gajiBersih
            ];
        });

        return response()->json($data);
    }
}