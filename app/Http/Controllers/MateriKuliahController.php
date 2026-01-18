<?php

namespace App\Http\Controllers;

use App\Models\MateriKuliah;
use Illuminate\Http\Request;

class MateriKuliahController extends Controller
{
    public function index()
    {
        $materi = MateriKuliah::latest()->get();
        return view('MateriKuliah.index', compact('materi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'  => 'required',
            'judul'     => 'required',
            'deskripsi' => 'nullable',
            'file_path'  => 'nullable|url',
        ]);

        // simpan ke DB
        MateriKuliah::create([
            'kelas_id' => $request->kelas_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path'=> $request->file_path,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil diupload!');
    }
}
