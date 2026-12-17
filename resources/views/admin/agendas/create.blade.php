@extends('layouts.admin')

@section('title', 'Tambah Agenda')
@section('page_title', 'Tambah Agenda Sekolah')

@section('content')
<div class="bg-white border border-rule p-6 max-w-2xl">
    <form action="{{ route('admin.agendas.store') }}" method="POST">
        @csrf
        @include('admin.agendas._form')
    </form>
</div>
@endsection
