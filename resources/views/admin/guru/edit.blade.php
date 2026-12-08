@extends('layouts.app')

@section('title', 'Edit Guru BK')
@section('page-title', 'Edit Data Guru BK')

@section('content')
    <x-page-header title="Edit Data Guru BK" :subtitle="'Perbarui data akun '.$guru->name.'.'">
        <a href="{{ route('admin.guru.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="mx-auto max-w-4xl">
        @include('admin.guru._form')
    </div>
@endsection
