<?php

namespace App\Http\Controllers;
use App\Models\MateriKuliah;

use Illuminate\Http\Request;

class MateriKuliahController extends Controller
{
    public function index()
    {
        $materi = MateriKuliah::all();
        return view('MateriKuliah.index', compact('materi'));
    }
}
