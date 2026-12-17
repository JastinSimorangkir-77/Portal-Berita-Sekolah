@extends('layouts.admin')

@section('title', 'Sunting Agenda')
@section('page_title', 'Sunting Agenda Sekolah')

@section('content')
<div class="bg-white border border-rule p-6 max-w-2xl">
    <form action="{{ route('admin.agendas.update', $agenda) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.agendas._form')
    </form>
</div>
@endsection
