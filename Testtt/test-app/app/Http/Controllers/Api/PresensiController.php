<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
        return response()->json(
            Presensi::with('pegawai')->get()
        );
    }

    public function store(Request $request)
    {
        $presensi = Presensi::create([
            'id_pegawai' => $request->id_pegawai,
            'tanggal' => $request->tanggal,
            'status_hadir' => $request->status_hadir,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'jam_masuk_normal' => $request->jam_masuk_normal,
            'jam_keluar_normal' => $request->jam_keluar_normal,
            'terlambat_menit' => $request->terlambat_menit,
            'lembur_menit' => $request->lembur_menit
        ]);

        return response()->json($presensi);
    }

    public function show(string $id)
    {
        return response()->json(
            Presensi::with('pegawai')->findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $presensi = Presensi::findOrFail($id);

        $presensi->update($request->all());

        return response()->json($presensi);
    }

    public function destroy(string $id)
    {
        Presensi::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}