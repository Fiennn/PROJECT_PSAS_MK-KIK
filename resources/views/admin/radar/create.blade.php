@extends('layouts.dashboard')

@section('title', 'Tambah Titik Radar AR')
@section('page_title', 'Tambah Titik Radar AR')
@section('page_description', 'Tambahkan penginapan baru atau Pos Pokdarwis & Wisata ke kompas AR Banyumas.')

@section('page_actions')
    <x-button :href="route('admin.radar.index')" variant="secondary">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        <span>Kembali ke Daftar</span>
    </x-button>
@endsection

@section('dashboard')
    <div class="max-w-4xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('admin.radar.store') }}">
                @csrf
                @include('admin.radar._form')
            </form>
        </x-card>
    </div>
@endsection
