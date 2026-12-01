<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    // Menampilkan seluruh data berita
    public function index()
    {
        $berita = Berita::latest()->get();

        return view('berita.index', compact('berita'));
    }

    // Menampilkan form berita
    public function create()
    {
        return view('berita.create');
    }

    // Menyimpan berita ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create([
            'judul_berita' => $request->judul_berita,
            'isi_berita' => $request->isi_berita,
            'kategori_berita' => $request->kategori_berita,
        ]);

        return redirect('/berita')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
