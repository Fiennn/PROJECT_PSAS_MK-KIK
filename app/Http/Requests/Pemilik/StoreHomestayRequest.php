<?php

namespace App\Http\Requests\Pemilik;

use App\Services\RadarService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHomestayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role->value === 'pemilik';
    }

    public function rules(): array
    {
        return [
            'nama_homestay' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:20', 'max:5000'],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'latitude' => ['nullable', 'required_if:tampilkan_di_radar,1', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_if:tampilkan_di_radar,1', 'numeric', 'between:-180,180'],
            'tampilkan_di_radar' => ['nullable', 'boolean'],
            'radar_kategori' => ['nullable', Rule::in(array_diff(RadarService::CATEGORIES, ['Pos Pokdarwis & Wisata']))],
            'radar_kecamatan' => ['nullable', 'string', 'max:100'],
            'radar_desa' => ['nullable', 'string', 'max:100'],
            'nama_bank' => ['nullable', 'string', 'max:60'],
            'nomor_rekening' => ['nullable', 'string', 'max:50'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'nomor_ewallet' => ['nullable', 'string', 'max:50'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id_fasilitas'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_homestay.required' => 'Nama homestay wajib diisi.',
            'nama_homestay.max' => 'Nama homestay maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi homestay wajib diisi.',
            'deskripsi.min' => 'Ceritakan homestay Anda minimal 20 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 5000 karakter.',
            'alamat.required' => 'Alamat homestay wajib diisi.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
            'latitude.required_if' => 'Isi koordinat latitude jika ingin menampilkan homestay di Radar AR.',
            'longitude.required_if' => 'Isi koordinat longitude jika ingin menampilkan homestay di Radar AR.',
            'latitude.between' => 'Koordinat latitude harus di antara -90 dan 90.',
            'longitude.between' => 'Koordinat longitude harus di antara -180 dan 180.',
            'nama_bank.max' => 'Nama bank maksimal 60 karakter.',
            'nomor_rekening.max' => 'Nomor rekening maksimal 50 karakter.',
            'atas_nama_rekening.max' => 'Nama pemilik rekening maksimal 100 karakter.',
            'nomor_ewallet.max' => 'Nomor QRIS / E-Wallet maksimal 50 karakter.',
            'fasilitas.*.exists' => 'Fasilitas yang dipilih tidak valid.',
        ];
    }
}
