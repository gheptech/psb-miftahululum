<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use App\Models\Instansi;
use App\Models\Jurusan;

class DataPendaftaranController extends Controller
{
    public function index(Request $request)
{
    $tahunAjaranId = $request->tahunAjaranId;
    $instansiId = $request->instansiId;

    $query = Pendaftaran::with('biodata', 'akademik', 'orangtua', 'instansi');

    if ($tahunAjaranId) {
        $query->where('tahun_ajaran_id', $tahunAjaranId);
    }

    if ($instansiId) {
        $query->where('instansi_id', $instansiId);
    }

    $pendaftarans = $query->get();
    $tahunAjarans = TahunAjaran::all();
    $instansis = Instansi::all();

    return view('data-pendaftaran.index', compact('pendaftarans', 'tahunAjarans', 'instansis', 'tahunAjaranId', 'instansiId'));
}



    public function create()
    {
        $tahunAjarans = TahunAjaran::all();
        $instansis = Instansi::all();
        $jurusans = Jurusan::all();
        return view('data-pendaftaran.create', compact('tahunAjarans', 'instansis', 'jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gelombang' => 'nullable|string',
            'no_daftar' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'instansi_id' => 'required|exists:instansis,id',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'document' => 'nullable|string',
            'payment' => 'nullable|string',
            'daftar_ulang' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        Pendaftaran::create($request->all());

        return redirect()->route('data-pendaftaran.index')->with('success', 'Pendaftaran berhasil dibuat.');
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with('user', 'instansi', 'jurusan', 'tahunAjaran')->findOrFail($id);
        return view('data-pendaftaran.show', compact('pendaftaran'));
    }

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $tahunAjarans = TahunAjaran::all();
        $instansis = Instansi::all();
        $jurusans = Jurusan::all();
        return view('data-pendaftaran.edit', compact('pendaftaran', 'tahunAjarans', 'instansis', 'jurusans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gelombang' => 'nullable|string',
            'no_daftar' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'instansi_id' => 'required|exists:instansis,id',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'document' => 'nullable|string',
            'payment' => 'nullable|string',
            'daftar_ulang' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        Pendaftaran::findOrFail($id)->update($request->all());

        return redirect()->route('data-pendaftaran.index')->with('success', 'Pendaftaran berhasil diupdate.');
    }

    public function destroy($id)
    {
        Pendaftaran::findOrFail($id)->delete();

        return redirect()->route('data-pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus.');
    }
}