@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('page-title', 'Edit Data Siswa')

@section('content')
    <x-page-header title="Edit Data Siswa" :subtitle="'Perbarui data akun '.$siswa->name.'.'">
        <a href="{{ route('admin.siswa.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </x-page-header>

    <div class="mx-auto max-w-4xl">
        @include('admin.siswa._form')
    </div>
@endsection
