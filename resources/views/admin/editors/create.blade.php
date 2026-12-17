@extends('layouts.admin')

@section('title', 'Tambah Akun Redaksi')
@section('page_title', 'Tambah Akun Redaksi')

@section('content')
<div class="bg-white border border-rule p-6 max-w-2xl">
    <form action="{{ route('admin.editors.store') }}" method="POST">
        @csrf
        @include('admin.editors._form')
    </form>
</div>
@endsection
