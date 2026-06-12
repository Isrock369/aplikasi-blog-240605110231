@extends('layouts.public')

@section('title', $artikel->judul . ' — Blog Kami')

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-custom">
        <a href="{{ route('public.index') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.index', ['kategori' => $artikel->id_kategori]) }}">
            {{ $artikel->kategori->nama_kategori }}
        </a>
        <span>/</span>
        <span style="color:#555;">{{ Str::limit($artikel->judul, 40) }}</span>
    </div>

    {{-- Gambar utama --}}
    <img src="{{ asset('storage/gambar/' . $artikel->gambar) }}"
         alt="{{ $artikel->judul }}"
         class="detail-gambar">

    {{-- Badge kategori --}}
    <div class="badge-kategori">{{ $artikel->kategori->nama_kategori }}</div>

    {{-- Judul --}}
    <h1 style="font-size:24px;font-weight:700;color:#1a1a1a;margin:10px 0 14px;line-height:1.35;">
        {{ $artikel->judul }}
    </h1>

    {{-- Meta penulis --}}
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;">
        <div style="width:36px;height:36px;border-radius:50%;background-color:#2e7d32;
                    color:#fff;font-size:14px;font-weight:700;display:flex;
                    align-items:center;justify-content:center;flex-shrink:0;">
            {{ strtoupper(substr($artikel->penulis->nama_depan, 0, 1)) }}
        </div>
        <div>
            <div style="font-size:13px;font-weight:600;color:#333;">
                {{ $artikel->penulis->nama_depan }} {{ $artikel->penulis->nama_belakang }}
            </div>
            <div style="font-size:11px;color:#999;">{{ $artikel->hari_tanggal }}</div>
        </div>
    </div>

    {{-- Isi artikel --}}
    <div class="detail-isi">
        @foreach(explode("\n", $artikel->isi) as $paragraf)
            @if(trim($paragraf) !== '')
                <p>{{ trim($paragraf) }}</p>
            @endif
        @endforeach
    </div>

    {{-- Kembali ke beranda --}}
    <div style="margin-top:32px;padding-top:20px;border-top:1px solid #f0f0f0;">
        <a href="{{ route('public.index') }}"
           style="font-size:13px;color:#2e7d32;text-decoration:none;font-weight:500;">
            &larr; Kembali ke Beranda
        </a>
    </div>
@endsection

@section('sidebar')
    <div class="sidebar-card">
        <h6>Artikel Terkait</h6>

        @forelse($artikelTerkait as $item)
        <a href="{{ route('public.show', $item->id) }}" class="terkait-item">
            <img src="{{ asset('storage/gambar/' . $item->gambar) }}"
                 alt="{{ $item->judul }}">
            <div>
                <div class="terkait-judul">{{ Str::limit($item->judul, 55) }}</div>
                <div class="terkait-tanggal">{{ $item->hari_tanggal }}</div>
            </div>
        </a>
        @empty
        <p style="font-size:12px;color:#999;font-style:italic;">
            Tidak ada artikel terkait.
        </p>
        @endforelse
    </div>
@endsection
