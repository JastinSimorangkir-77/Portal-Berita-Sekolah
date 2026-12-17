@extends('layouts.admin')

@section('title', 'Sunting Foto Galeri')
@section('page_title', 'Sunting Foto Galeri')

@section('content')
<div class="bg-white border border-neutral-200 p-6 max-w-2xl">
    <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.galleries._form')
    </form>
</div>
@endsection
