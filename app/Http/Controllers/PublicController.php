<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\KategoriArtikel;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriArtikel::withCount('artikel')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        $totalArtikel = Artikel::count();

        $query = Artikel::with('penulis', 'kategori')
            ->orderBy('id', 'desc');

        $kategoriAktif = null;
        if ($request->has('kategori') && $request->kategori !== '') {
            $kategoriAktif = KategoriArtikel::findOrFail($request->kategori);
            $query->where('id_kategori', $request->kategori);
        }

        $artikel = $query->take(5)->get();

        return view('public.index', compact(
            'artikel',
            'kategoriList',
            'kategoriAktif',
            'totalArtikel'
        ));
    }

    public function show($id)
    {
        $artikel = Artikel::with('penulis', 'kategori')->findOrFail($id);

        $artikelTerkait = Artikel::with('penulis', 'kategori')
            ->where('id_kategori', $artikel->id_kategori)
            ->where('id', '!=', $artikel->id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('public.show', compact('artikel', 'artikelTerkait'));
    }
}
