@extends('layouts.dashboard')

@section('title', 'Edit Titik Radar AR')
@section('page_title', 'Edit Titik Radar AR')
@section('page_description', 'Perbarui koordinat, kategori, atau tautan homestay untuk ' . $shelter->nama . '.')

@section('page_actions')
    <x-button :href="route('radar.index', ['target' => $shelter->id_shelter])" variant="secondary" target="_blank">
        <span class="material-symbols-outlined text-sm">radar</span>
        <span>Lihat di Radar AR</span>
    </x-button>
    <x-button :href="route('admin.radar.index')" variant="secondary">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        <span>Kembali</span>
    </x-button>
@endsection

@section('dashboard')
    <div class="max-w-4xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('admin.radar.update', $shelter) }}">
                @csrf
                @method('PUT')
                @include('admin.radar._form', ['shelter' => $shelter])
            </form>
        </x-card>
    </div>
@endsection
