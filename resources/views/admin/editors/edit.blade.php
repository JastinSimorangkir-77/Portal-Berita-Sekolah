@extends('layouts.admin')

@section('title', 'Sunting Akun Redaksi')
@section('page_title', 'Sunting Akun Redaksi')

@section('content')
<div class="bg-white border border-rule p-6 max-w-2xl">
    <form action="{{ route('admin.editors.update', $editor) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.editors._form')
    </form>
</div>
@endsection
