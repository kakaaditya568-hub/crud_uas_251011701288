@extends('layouts.admin')
@section('title', 'Edit Menu')
@section('heading', 'Edit Menu ' . $menu->kode_menu)

@section('content')
<div class="panel">
    <form action="{{ route('menu.update', $menu) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.menu._form')
    </form>
</div>
@endsection
