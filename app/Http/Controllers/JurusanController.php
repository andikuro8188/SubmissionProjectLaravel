<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    // Menampilkan daftar jurusan
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    // Menampilkan form tambah jurusan
    public function create()
    {
        return view('jurusan.create');
    }

    // Menyimpan data jurusan baru
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        Jurusan::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    // Memproses perubahan data
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode,' . $id,
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
