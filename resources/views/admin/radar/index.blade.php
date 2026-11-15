@extends('layouts.dashboard')

@section('title', 'Kelola Titik Radar AR')
@section('page_title', 'Kelola Titik Radar AR')
@section('page_description', 'Atur titik penginapan, homestay terhubung booking, serta pos wisata Pokdarwis di Radar Penunjuk Arah AR Banyumas.')

@section('page_actions')
    <x-button :href="route('radar.index')" variant="secondary" target="_blank">
        <span class="material-symbols-outlined text-sm">radar</span>
        <span>Buka Radar AR</span>
    </x-button>
    <x-button :href="route('admin.radar.create')" variant="primary">
        <span class="material-symbols-outlined text-sm">add_location_alt</span>
        <span>Tambah Titik Radar</span>
    </x-button>
@endsection

@section('dashboard')
    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- KPI Summary -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-card padding="p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Titik Radar</span>
                    <span class="material-symbols-outlined text-[#13391b] text-xl">pin_drop</span>
                </div>
                <p class="mt-2 font-display text-3xl font-bold text-[#13391b]">{{ $stats['total'] ?? 0 }}</p>
                <p class="mt-1 text-xs text-stone-500">Seluruh titik terdaftar</p>
            </x-card>

            <x-card padding="p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Aktif di Kompas AR</span>
                    <span class="material-symbols-outlined text-emerald-600 text-xl">sensors</span>
                </div>
                <p class="mt-2 font-display text-3xl font-bold text-emerald-700">{{ $stats['aktif'] ?? 0 }}</p>
                <p class="mt-1 text-xs text-stone-500">Tampil ke wisatawan</p>
            </x-card>

            <x-card padding="p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Terhubung Booking</span>
                    <span class="material-symbols-outlined text-[#ea580c] text-xl">home_work</span>
                </div>
                <p class="mt-2 font-display text-3xl font-bold text-[#ea580c]">{{ $stats['linked'] ?? 0 }}</p>
                <p class="mt-1 text-xs text-stone-500">Bisa langsung pesan kamar</p>
            </x-card>

            <x-card padding="p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Pos Pokdarwis &amp; Wisata</span>
                    <span class="material-symbols-outlined text-amber-600 text-xl">flag</span>
                </div>
                <p class="mt-2 font-display text-3xl font-bold text-stone-800">{{ $stats['landmarks'] ?? 0 }}</p>
                <p class="mt-1 text-xs text-stone-500">Landmark &amp; pusat informasi</p>
            </x-card>
        </div>

        <!-- Filter & Search -->
        <x-card padding="p-5">
            <form method="GET" action="{{ route('admin.radar.index') }}" class="grid gap-3 md:grid-cols-12 items-end">
                <div class="md:col-span-5">
                    <label for="filter_q" class="label">Cari Nama, Kode, atau Desa</label>
                    <input
                        id="filter_q"
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Contoh: Baturraden Asri, POS-001, Karangsalam..."
                        class="field text-sm"
                    />
                </div>
                <div class="md:col-span-3">
                    <label for="filter_kategori" class="label">Kategori</label>
                    <select id="filter_kategori" name="kategori" class="field text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(($filters['kategori'] ?? '') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="filter_status" class="label">Status</label>
                    <select id="filter_status" name="status" class="field text-sm">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
                        <option value="linked" @selected(($filters['status'] ?? '') === 'linked')>Terhubung Booking</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2.5 text-xs font-bold text-white transition">
                        <span class="material-symbols-outlined text-sm">search</span>
                        <span>Filter</span>
                    </button>
                    @if (!empty($filters['q']) || !empty($filters['kategori']) || !empty($filters['status']))
                        <a href="{{ route('admin.radar.index') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-xs font-bold text-stone-700 hover:bg-stone-50" title="Reset Filter">
                            <span class="material-symbols-outlined text-sm">close</span>
                        </a>
                    @endif
                </div>
            </form>
        </x-card>

        <!-- Data Table -->
        <x-card padding="p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                    <thead class="bg-stone-50/80 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-5 py-3.5">Titik Radar</th>
                            <th class="px-5 py-3.5">Kategori &amp; Tipe</th>
                            <th class="px-5 py-3.5">Wilayah &amp; Koordinat</th>
                            <th class="px-5 py-3.5">Koneksi Booking</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @forelse ($shelters as $shelter)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $shelter->tipe_shelter === 'pos_wisata' ? 'bg-amber-100 text-amber-800' : 'bg-[#13391b]/10 text-[#13391b]' }}">
                                            <span class="material-symbols-outlined text-base">{{ $shelter->tipe_shelter === 'pos_wisata' ? 'flag' : 'cottage' }}</span>
                                        </span>
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-bold text-stone-900">{{ $shelter->nama }}</span>
                                                @if ($shelter->kode_shelter)
                                                    <span class="rounded-md bg-stone-100 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-stone-600">{{ $shelter->kode_shelter }}</span>
                                                @endif
                                            </div>
                                            <p class="mt-0.5 text-xs text-stone-500 line-clamp-1">{{ $shelter->alamat }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $shelter->tipe_shelter === 'pos_wisata' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-stone-100 text-stone-800' }}">
                                        {{ $shelter->kategori }}
                                    </span>
                                    <div class="mt-1 flex items-center gap-1.5 text-[11px] text-stone-500">
                                        @if ($shelter->is_mitra_pokdarwis)
                                            <span class="text-emerald-700 font-semibold">• Mitra Pokdarwis</span>
                                        @endif
                                        @if ($shelter->elevasi_mdpl)
                                            <span>• {{ $shelter->elevasi_mdpl }} mdpl</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-xs font-semibold text-stone-800">{{ $shelter->desa }}, Kec. {{ $shelter->kecamatan }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] text-stone-500">
                                        {{ number_format((float) $shelter->latitude, 5) }}, {{ number_format((float) $shelter->longitude, 5) }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @if ($shelter->homestay)
                                        <a href="{{ route('homestay.show', $shelter->homestay->id_homestay) }}" target="_blank" class="inline-flex items-center gap-1 rounded-full bg-orange-50 border border-orange-200 px-2.5 py-1 text-xs font-bold text-[#ea580c] hover:bg-orange-100 transition">
                                            <span class="material-symbols-outlined text-sm">link</span>
                                            <span>{{ Str::limit($shelter->homestay->nama_homestay, 24) }}</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-stone-400">Direktori / Pos mandiri</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <form method="POST" action="{{ route('admin.radar.toggle', $shelter) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="Klik untuk ubah status tampil di Radar AR"
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition {{ $shelter->is_aktif ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-stone-200 text-stone-600 hover:bg-stone-300' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $shelter->is_aktif ? 'bg-emerald-600' : 'bg-stone-500' }}"></span>
                                            <span>{{ $shelter->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 align-top text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('radar.index', ['target' => $shelter->id_shelter]) }}"
                                            target="_blank"
                                            title="Pratinjau di Radar AR"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100 hover:text-[#13391b] transition"
                                        >
                                            <span class="material-symbols-outlined text-base">radar</span>
                                        </a>
                                        <a
                                            href="{{ route('admin.radar.edit', $shelter) }}"
                                            title="Edit Titik"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100 hover:text-[#13391b] transition"
                                        >
                                            <span class="material-symbols-outlined text-base">edit</span>
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.radar.destroy', $shelter) }}"
                                            onsubmit="return confirm('Hapus titik Radar AR {{ addslashes($shelter->nama) }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus Titik"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition"
                                            >
                                                <span class="material-symbols-outlined text-base">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <span class="material-symbols-outlined text-4xl text-stone-300">location_off</span>
                                    <p class="mt-2 font-semibold text-stone-700">Belum ada titik Radar AR sesuai filter.</p>
                                    <p class="mt-1 text-xs text-stone-500">Tambahkan titik penginapan atau Pos Pokdarwis baru untuk menampilkannya di kompas AR.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($shelters->hasPages())
                <div class="border-t border-stone-200 bg-stone-50/50 px-5 py-3.5">
                    {{ $shelters->links() }}
                </div>
            @endif
        </x-card>
    </div>
@endsection
