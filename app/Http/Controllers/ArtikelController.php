<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikel = [
            [
                "title" => "Panduan Jitu untuk Memilih Hasil Pertanian Berkualitas—Setiap Saat",
                "excerpt" => "Mengetahui cara memilih hasil pertanian segar terbaik seperti seorang ahli adalah keterampilan hidup yang dapat dipelajari...",
                "image" => "https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=400&h=300&fit=crop",
                "link" => "https://www.hgofarms.com/2022/09/16/picking-great-produce/"
            ],
            [
                "title" => "8 Tips Memilih Bibit Pertanian Untuk Hasil Panen yang Unggul",
                "excerpt" => "Memilih bibit pertanian yang berkualitas merupakan langkah krusial dalam memastikan keberhasilan usaha pertanian...",
                "image" => "https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=400&h=300&fit=crop",
                "link" => "https://kanjabung.com/tips-memilih-bibit-pertanian/"
            ],
            [
                "title" => "Cara Menanam dan Merawat Tanaman Cabai di Rumah agar Tumbuh Subur dan Berbuah Lebat",
                "excerpt" => "Makan tanpa sambal rasanya ada yang kurang. Menanam cabai sendiri di rumah ternyata mudah dan menyenangkan jika dilakukan dengan perawatan yang tepat...",
                "image" => "https://images.unsplash.com/photo-1588252303782-cb80119abd6d?w=400&h=300&fit=crop",
                "link" => "https://www.corteva.com/id/berita/Cara-Menanam-dan-Merawat-Tanaman-Cabai-di-Rumah-agar-Tumbuh-Subur-dan-Berbuah-Lebat.html"
            ],
            [
                "title" => "Cara Menanam Bibit Tanaman di Kebun dengan Benar",
                "excerpt" => "Sebelum ditanam di kebun, benih perlu disemai terlebih dahulu menggunakan media tanam yang baik agar pertumbuhan tanaman menjadi optimal...",
                "image" => "https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?w=400&h=300&fit=crop",
                "link" => "https://www.kompas.com/homey/read/2024/04/02/154400276/cara-menanam-bibit-tanaman-di-kebun-dengan-benar"
            ],
            [
                "title" => "Teknologi Irigasi Tetes: Hemat Air, Panen Maksimal",
                "excerpt" => "Teknologi irigasi tetes merupakan sistem pengairan modern yang mampu menghemat penggunaan air hingga 40-60% dibandingkan sistem konvensional...",
                "image" => "https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=400&h=300&fit=crop",
                "link" => "https://pertanian.uma.ac.id/teknologi-irigasi-tetes-hemat-air-panen-maksimal/"
            ]
        ];

        return response()->json($artikel);
    }

    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Artikel berhasil ditambahkan'
        ]);
    }
}