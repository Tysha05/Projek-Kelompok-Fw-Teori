<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class PendudukController extends Controller
{
    // READ - Menampilkan seluruh data penduduk
    public function index()
    {
        return response()->json(Penduduk::all());
    }

    // CREATE - Menambahkan data penduduk
    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required',
            'jenis_kelamin'  => 'required',
            'pekerjaan'      => 'required',
            'alamat'         => 'required',
        ]);

        $penduduk = Penduduk::create($request->all());

        return response()->json([
            'message' => 'Data penduduk berhasil ditambahkan',
            'data'    => $penduduk
        ], 201);
    }

    // READ DETAIL - Menampilkan detail penduduk
    public function show($id)
    {
        return response()->json(Penduduk::findOrFail($id));
    }

    // UPDATE - Mengubah data penduduk
    public function update(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->update($request->all());

        return response()->json([
            'message' => 'Data penduduk berhasil diperbarui',
            'data'    => $penduduk
        ]);
    }

    // DELETE - Menghapus data penduduk
    public function destroy($id)
    {
        Penduduk::destroy($id);

        return response()->json([
            'message' => 'Data penduduk berhasil dihapus'
        ]);
    }
}
