<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        return response()->json(Artikel::all());
    }

    public function store(Request $request)
    {
        $artikel = Artikel::create([
            'judul' => $request->judul,
            'isi' => $request->isi
        ]);

        return response()->json([
            'message' => 'Artikel berhasil ditambahkan',
            'data' => $artikel
        ]);
    }
}