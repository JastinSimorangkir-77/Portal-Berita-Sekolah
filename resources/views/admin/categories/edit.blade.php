@extends('layouts.admin')

@section('title', 'Sunting Kategori')
@section('page_title', 'Sunting Kategori Rubrik')

@section('content')
<div class="bg-white border border-rule p-6 max-w-2xl">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
    </form>
</div>
@endsection
