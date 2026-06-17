<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        return response()->json(
            Pegawai::with('jabatan')->get()
        );
    }

    public function store(Request $request)
    {
        $pegawai = Pegawai::create([
            'nama' => $request->nama,
            'gelar' => $request->gelar,
            'id_jabatan' => $request->id_jabatan
        ]);

        return response()->json($pegawai);
    }

    public function show(string $id)
    {
        return response()->json(
            Pegawai::with('jabatan')->findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $pegawai->update([
            'nama' => $request->nama,
            'gelar' => $request->gelar,
            'id_jabatan' => $request->id_jabatan
        ]);

        return response()->json($pegawai);
    }

    public function destroy(string $id)
    {
        Pegawai::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}