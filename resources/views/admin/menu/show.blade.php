@extends('layouts.admin')
@section('title', 'Detail Menu')
@section('heading', 'Detail Menu ' . $menu->kode_menu)

@section('content')
<div class="panel">
    <div class="row g-4">
        <div class="col-md-5">
            <img src="{{ $menu->gambar_url }}" class="preview" style="max-width:100%" alt="{{ $menu->nama_menu }}">
        </div>
        <div class="col-md-7">
            <h2 class="h4">{{ $menu->nama_menu }}</h2>
            <p class="text-muted">{{ $menu->deskripsi }}</p>
            <table class="table table-sm w-auto">
                <tr><th class="pe-4">ID Menu</th><td>{{ $menu->kode_menu }}</td></tr>
                <tr><th>Kategori</th><td>{{ $menu->kategori }}</td></tr>
                <tr><th>Harga</th><td>{{ $menu->harga_rupiah }}</td></tr>
                <tr><th>Level pedas</th><td><span class="heat heat-{{ $menu->level_index }}">{{ $menu->level_pedas }}</span></td></tr>
                <tr><th>Dibuat</th><td>{{ $menu->created_at?->format('d-m-Y H:i') }}</td></tr>
                <tr><th>Diperbarui</th><td>{{ $menu->updated_at?->format('d-m-Y H:i') }}</td></tr>
            </table>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('menu.edit', $menu) }}" class="btn btn-chili"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
