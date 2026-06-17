<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    // GET ALL
    public function index()
    {
        return response()->json(Jabatan::all());
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string',
            'gaji_pokok' => 'required|numeric',
        ]);

        $jabatan = Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $jabatan
        ]);
    }

    // SHOW
    public function show(string $id)
    {
        return response()->json(
            Jabatan::findOrFail($id)
        );
    }

    // UPDATE
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|string',
            'gaji_pokok' => 'required|numeric',
        ]);

        $jabatan = Jabatan::findOrFail($id);

        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
        ]);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $jabatan
        ]);
    }

    // DELETE
    public function destroy(string $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}