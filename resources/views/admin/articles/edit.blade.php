@extends('layouts.admin')

@section('title', 'Sunting Berita')
@section('page_title', 'Sunting Berita')

@section('content')
<div class="bg-white border border-rule p-6 max-w-4xl">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.articles._form')
    </form>
</div>
@endsection
