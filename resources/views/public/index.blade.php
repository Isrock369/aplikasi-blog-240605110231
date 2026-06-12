@extends('layouts.public')

@section('title', 'Beranda — Blog Kami')

@section('content')
    @forelse($artikel as $item)
    <div class="artikel-card">
        <img src="{{ asset('storage/gambar/' . $item->gambar) }}"
             alt="{{ $item->judul }}">
        <div class="card-body">
            <div class="badge-kategori">{{ $item->kategori->nama_kategori }}</div>
            <h2>{{ $item->judul }}</h2>
            <div class="meta">
                <div class="avatar">
                    {{ strtoupper(substr($item->penulis->nama_depan, 0, 1)) }}
                </div>
                <span>{{ $item->penulis->nama_depan }} {{ $item->penulis->nama_belakang }}</span>
                <span>&bull;</span>
                <span>{{ $item->hari_tanggal }}</span>
            </div>
            <p>{{ Str::limit(strip_tags($item->isi), 200) }}</p>
            <a href="{{ route('public.show', $item->id) }}" class="btn-baca">
                Baca Selengkapnya &rarr;
            </a>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px 0;color:#999;">
        <p style="font-size:15px;">Belum ada artikel yang tersedia.</p>
    </div>
    @endforelse
@endsection

@section('sidebar')
    <div class="sidebar-card">
        <h6>Kategori Artikel</h6>

        <a href="{{ route('public.index') }}"
           class="kategori-item {{ is_null($kategoriAktif) ? 'active' : '' }}">
            <span>Semua Artikel</span>
            <span class="count">{{ $totalArtikel }}</span>
        </a>

        @foreach($kategoriList as $kat)
        <a href="{{ route('public.index', ['kategori' => $kat->id]) }}"
           class="kategori-item {{ isset($kategoriAktif) && $kategoriAktif->id == $kat->id ? 'active' : '' }}">
            <span>{{ $kat->nama_kategori }}</span>
            <span class="count">{{ $kat->artikel_count }}</span>
        </a>
        @endforeach
    </div>
@endsection
