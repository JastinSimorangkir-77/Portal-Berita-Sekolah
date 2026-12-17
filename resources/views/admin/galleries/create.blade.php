@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('page_title', 'Tambah Foto Galeri')

@section('content')
<div class="bg-white border border-neutral-200 p-6 max-w-2xl">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galleries._form')
    </form>
</div>
@endsection
