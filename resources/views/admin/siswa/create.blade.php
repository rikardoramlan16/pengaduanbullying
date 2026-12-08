@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page-title', 'Tambah Siswa')

@section('content')
    <x-page-header title="Tambah Siswa" subtitle="Buat akun siswa baru untuk mengakses sistem pengaduan.">
        <a href="{{ route('admin.siswa.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="mx-auto max-w-4xl">
        @include('admin.siswa._form')
    </div>
@endsection
