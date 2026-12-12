@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat"><div class="num">{{ $total }}</div><div class="lbl">Total menu</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat"><div class="num">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div><div class="lbl">Rata-rata harga</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat"><div class="num">{{ $pedasCount }}</div><div class="lbl">Menu pedas &amp; sangat pedas</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat"><div class="num">{{ $perKategori->count() }}</div><div class="lbl">Kategori terpakai</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <h2 class="h6 mb-3">Jumlah menu per kategori</h2>
            @forelse ($perKategori as $nama => $jumlah)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $nama }}</span><strong>{{ $jumlah }}</strong></div>
            @empty
                <p class="text-muted mb-0">Belum ada data.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 mb-0">Menu terbaru</h2>
                <a href="{{ route('menu.create') }}" class="btn btn-chili btn-sm"><i class="bi bi-plus-lg"></i> Tambah menu</a>
            </div>
            @forelse ($terbaru as $m)
                <div class="d-flex align-items-center gap-3 border-bottom py-2">
                    <img src="{{ $m->gambar_url }}" class="thumb" alt="">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $m->nama_menu }}</div>
                        <div class="small text-muted">{{ $m->kategori }}</div>
                    </div>
                    <div class="text-end">{{ $m->harga_rupiah }}</div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada menu. Mulai dengan menambahkan menu pertama.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
