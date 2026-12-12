@extends('layouts.admin')
@section('title', 'Tambah Menu')
@section('heading', 'Tambah Menu')

@section('content')
<div class="panel">
    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.menu._form')
    </form>
</div>
@endsection
