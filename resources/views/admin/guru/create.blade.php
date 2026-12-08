@extends('layouts.app')

@section('title', 'Tambah Guru BK')
@section('page-title', 'Tambah Guru BK')

@section('content')
    <x-page-header title="Tambah Guru BK" subtitle="Buat akun Guru Bimbingan Konseling baru.">
        <a href="{{ route('admin.guru.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="mx-auto max-w-4xl">
        @include('admin.guru._form')
    </div>
@endsection
