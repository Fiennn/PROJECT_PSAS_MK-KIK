@php
    $isEdit = isset($shelter) && $shelter;
@endphp

<div class="space-y-6">
    <!-- Koneksi Homestay (Opsional) -->
    <div class="rounded-2xl border border-stone-200 bg-stone-50/80 p-4">
        <label for="id_homestay" class="label flex items-center gap-1.5 text-[#13391b]">
            <span class="material-symbols-outlined text-base text-[#ea580c]">link</span>
            <span>Hubungkan ke Homestay Sistem Booking (Opsional)</span>
        </label>
        <select id="id_homestay" name="id_homestay" class="field text-sm mt-1">
            <option value="">-- Titik Mandiri / Pos Wisata (Tidak terhubung kamar booking) --</option>
            @foreach ($homestays as $hs)
                <option value="{{ $hs->id_homestay }}" @selected((string) old('id_homestay', $isEdit ? $shelter->id_homestay : '') === (string) $hs->id_homestay)>
                    {{ $hs->nama_homestay }} — {{ Str::limit($hs->alamat, 60) }}
                </option>
            @endforeach
        </select>
        <p class="hint mt-1.5">
            Jika dihubungkan, wisatawan yang memilih titik ini di Radar AR akan melihat harga kamar mulai dan tombol langsung ke halaman booking. Koordinat di bawah juga otomatis disinkronkan ke data homestay.
        </p>
        @error('id_homestay')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <!-- Identitas Titik -->
    <div>
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#13391b] border-b border-stone-200 pb-2 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-base">badge</span>
            <span>Identitas &amp; Kategori Titik</span>
        </h3>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="nama" class="label">Nama Homestay / Pos Wisata <span class="text-red-500">*</span></label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama', $isEdit ? $shelter->nama : '') }}"
                    placeholder="Contoh: Pos Informasi Pokdarwis Baturraden atau Villa Asri"
                    required
                    class="field @error('nama') field-error @enderror"
                />
                @error('nama')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori" class="label">Kategori <span class="text-red-500">*</span></label>
                <select id="kategori" name="kategori" required class="field @error('kategori') field-error @enderror">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('kategori', $isEdit ? $shelter->kategori : 'Homestay') === $cat)>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tipe_shelter" class="label">Tipe Titik Radar</label>
                <select id="tipe_shelter" name="tipe_shelter" class="field @error('tipe_shelter') field-error @enderror">
                    @foreach ($types as $key => $label)
                        <option value="{{ $key }}" @selected(old('tipe_shelter', $isEdit ? $shelter->tipe_shelter : 'penginapan') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <p class="hint mt-1">Otomatis menjadi Pos Wisata jika kategori "Pos Pokdarwis &amp; Wisata".</p>
                @error('tipe_shelter')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kode_shelter" class="label">Kode Shelter (Opsional)</label>
                <input
                    id="kode_shelter"
                    type="text"
                    name="kode_shelter"
                    value="{{ old('kode_shelter', $isEdit ? $shelter->kode_shelter : '') }}"
                    placeholder="Kosongkan untuk generate otomatis (SHL-XXX / POS-XXX)"
                    class="field font-mono text-xs @error('kode_shelter') field-error @enderror"
                />
                @error('kode_shelter')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="elevasi_mdpl" class="label">Elevasi (mdpl)</label>
                <input
                    id="elevasi_mdpl"
                    type="number"
                    min="0"
                    max="5000"
                    name="elevasi_mdpl"
                    value="{{ old('elevasi_mdpl', $isEdit ? $shelter->elevasi_mdpl : '') }}"
                    placeholder="Contoh: 680"
                    class="field @error('elevasi_mdpl') field-error @enderror"
                />
                @error('elevasi_mdpl')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Wilayah & Kontak -->
    <div>
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#13391b] border-b border-stone-200 pb-2 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-base">map</span>
            <span>Wilayah, Deskripsi &amp; Kontak</span>
        </h3>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="kecamatan" class="label">Kecamatan <span class="text-red-500">*</span></label>
                <input
                    id="kecamatan"
                    type="text"
                    name="kecamatan"
                    value="{{ old('kecamatan', $isEdit ? $shelter->kecamatan : '') }}"
                    placeholder="Contoh: BATURRADEN"
                    required
                    class="field @error('kecamatan') field-error @enderror"
                />
                @error('kecamatan')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="desa" class="label">Desa / Kelurahan <span class="text-red-500">*</span></label>
                <input
                    id="desa"
                    type="text"
                    name="desa"
                    value="{{ old('desa', $isEdit ? $shelter->desa : '') }}"
                    placeholder="Contoh: KARANGSALAM"
                    required
                    class="field @error('desa') field-error @enderror"
                />
                @error('desa')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="alamat" class="label">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="2"
                    required
                    placeholder="Tuliskan jalan, RT/RW, atau patokan menuju lokasi..."
                    class="field @error('alamat') field-error @enderror"
                >{{ old('alamat', $isEdit ? $shelter->alamat : '') }}</textarea>
                @error('alamat')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="deskripsi" class="label">Deskripsi Singkat di Kartu Radar</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="2"
                    placeholder="Keunggulan lokasi, akses jalur wisata, atau fasilitas pos..."
                    class="field @error('deskripsi') field-error @enderror"
                >{{ old('deskripsi', $isEdit ? $shelter->deskripsi : '') }}</textarea>
                @error('deskripsi')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jam_operasional" class="label">Jam Operasional</label>
                <input
                    id="jam_operasional"
                    type="text"
                    name="jam_operasional"
                    value="{{ old('jam_operasional', $isEdit ? $shelter->jam_operasional : '24 Jam (Check-in 14.00)') }}"
                    placeholder="Contoh: 08.00 - 17.00 WIB"
                    class="field @error('jam_operasional') field-error @enderror"
                />
                @error('jam_operasional')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_hp" class="label">Nomor WhatsApp / Telepon</label>
                <input
                    id="no_hp"
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp', $isEdit ? ($shelter->no_hp ?? $shelter->no_telepon) : '') }}"
                    placeholder="Contoh: 081234567890"
                    class="field @error('no_hp') field-error @enderror"
                />
                @error('no_hp')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="instagram" class="label">Akun Instagram (Opsional)</label>
                <input
                    id="instagram"
                    type="text"
                    name="instagram"
                    value="{{ old('instagram', $isEdit ? $shelter->instagram : '') }}"
                    placeholder="Contoh: @pokdarwis_baturraden"
                    class="field @error('instagram') field-error @enderror"
                />
                @error('instagram')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Coordinate Picker Peta Interaktif -->
    @include('partials.coordinate-picker', [
        'lat' => $isEdit ? $shelter->latitude : null,
        'lng' => $isEdit ? $shelter->longitude : null,
        'showToggle' => false,
        'showRadarMeta' => false,
    ])

    <!-- Status Tampil & Mitra -->
    <div class="grid gap-4 sm:grid-cols-2 rounded-2xl border border-stone-200 bg-stone-50/60 p-4">
        <label class="flex items-start gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_aktif"
                value="1"
                @checked(old('is_aktif', $isEdit ? $shelter->is_aktif : true))
                class="mt-0.5 h-4 w-4 rounded border-stone-300 text-[#13391b] focus:ring-[#13391b]"
            />
            <span class="text-xs">
                <strong class="block text-stone-900">Aktif di Radar AR Publik</strong>
                <span class="text-stone-500">Jika nonaktif, titik tersimpan di arsip admin namun tidak muncul di kompas wisatawan.</span>
            </span>
        </label>

        <label class="flex items-start gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_mitra_pokdarwis"
                value="1"
                @checked(old('is_mitra_pokdarwis', $isEdit ? $shelter->is_mitra_pokdarwis : true))
                class="mt-0.5 h-4 w-4 rounded border-stone-300 text-[#13391b] focus:ring-[#13391b]"
            />
            <span class="text-xs">
                <strong class="block text-stone-900">Terverifikasi Mitra Pokdarwis</strong>
                <span class="text-stone-500">Menampilkan lencana resmi desa wisata pada detail target Radar AR.</span>
            </span>
        </label>
    </div>

    <!-- Footer Buttons -->
    <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-200">
        <x-button :href="route('admin.radar.index')" variant="secondary">
            Batal
        </x-button>
        <x-button type="submit" variant="primary">
            <span class="material-symbols-outlined text-sm">save</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Titik Radar' }}</span>
        </x-button>
    </div>
</div>
