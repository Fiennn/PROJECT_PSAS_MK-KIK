@php
    $initialLat = old('latitude', $lat ?? null);
    $initialLng = old('longitude', $lng ?? null);
    $showToggle = $showToggle ?? true;
    $showRadarMeta = $showRadarMeta ?? false;
    $isRadarChecked = old('tampilkan_di_radar', $radarEnabled ?? false);
    $mapId = $mapId ?? 'coord-picker-map-' . uniqid();
@endphp

@once
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            .leaflet-container { font-family: 'Plus Jakarta Sans', sans-serif; z-index: 10; }
        </style>
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endpush
@endonce

<div
    x-data="{
        lat: '{{ $initialLat !== null ? $initialLat : '' }}',
        lng: '{{ $initialLng !== null ? $initialLng : '' }}',
        showInRadar: {{ $isRadarChecked ? 'true' : 'false' }},
        gpsLoading: false,
        map: null,
        marker: null,

        init() {
            const boot = () => {
                if (typeof L === 'undefined') {
                    setTimeout(boot, 100);
                    return;
                }
                const startLat = this.lat !== '' && !isNaN(parseFloat(this.lat)) ? parseFloat(this.lat) : -7.32645;
                const startLng = this.lng !== '' && !isNaN(parseFloat(this.lng)) ? parseFloat(this.lng) : 109.22985;
                const zoom = (this.lat !== '' && this.lng !== '') ? 15 : 12;

                this.map = L.map('{{ $mapId }}', { scrollWheelZoom: false }).setView([startLat, startLng], zoom);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(this.map);

                if (this.lat !== '' && this.lng !== '') {
                    this.placeMarker(startLat, startLng);
                }

                this.map.on('click', (e) => {
                    this.setCoords(e.latlng.lat, e.latlng.lng);
                });

                setTimeout(() => this.map.invalidateSize(), 250);
            };
            this.$nextTick(boot);
        },

        placeMarker(latVal, lngVal) {
            if (!this.map) return;
            if (!this.marker) {
                this.marker = L.marker([latVal, lngVal], { draggable: true }).addTo(this.map);
                this.marker.on('dragend', (ev) => {
                    const pos = ev.target.getLatLng();
                    this.lat = pos.lat.toFixed(7);
                    this.lng = pos.lng.toFixed(7);
                    this.showInRadar = true;
                });
            } else {
                this.marker.setLatLng([latVal, lngVal]);
            }
        },

        setCoords(latVal, lngVal) {
            this.lat = Number(latVal).toFixed(7);
            this.lng = Number(lngVal).toFixed(7);
            this.showInRadar = true;
            this.placeMarker(latVal, lngVal);
            if (this.map) {
                this.map.panTo([latVal, lngVal]);
            }
        },

        syncFromInputs() {
            const pLat = parseFloat(this.lat);
            const pLng = parseFloat(this.lng);
            if (!isNaN(pLat) && !isNaN(pLng) && pLat >= -90 && pLat <= 90 && pLng >= -180 && pLng <= 180) {
                this.placeMarker(pLat, pLng);
                if (this.map) {
                    this.map.setView([pLat, pLng], 15);
                }
            }
        },

        detectGps() {
            if (!navigator.geolocation) {
                alert('Peramban tidak mendukung deteksi GPS otomatis.');
                return;
            }
            this.gpsLoading = true;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.gpsLoading = false;
                    this.setCoords(pos.coords.latitude, pos.coords.longitude);
                    if (this.map) this.map.setZoom(16);
                },
                (err) => {
                    this.gpsLoading = false;
                    alert('Gagal membaca GPS: ' + err.message);
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },

        clearCoords() {
            this.lat = '';
            this.lng = '';
            this.showInRadar = false;
            if (this.marker && this.map) {
                this.map.removeLayer(this.marker);
                this.marker = null;
            }
        }
    }"
    class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-xs space-y-5"
>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-stone-100">
        <div class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50 text-[#ea580c]">
                <span class="material-symbols-outlined text-lg">radar</span>
            </span>
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-stone-900">
                    {{ $title ?? 'Titik Koordinat GPS & Radar AR' }}
                </h2>
                <p class="text-xs text-stone-500">
                    {{ $subtitle ?? 'Klik di peta atau gunakan GPS agar lokasi dapat dipandu langsung oleh Radar AR wisatawan.' }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                @click="detectGps()"
                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#13391b] px-4 py-2 text-xs font-bold border border-emerald-200 transition cursor-pointer"
            >
                <span class="material-symbols-outlined text-sm" :class="{ 'animate-spin': gpsLoading }">my_location</span>
                <span x-text="gpsLoading ? 'Mencari GPS...' : 'Ambil GPS Saya'"></span>
            </button>
            <button
                type="button"
                x-show="lat !== '' || lng !== ''"
                @click="clearCoords()"
                class="inline-flex items-center gap-1 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 px-3 py-2 text-xs font-semibold transition cursor-pointer"
            >
                <span class="material-symbols-outlined text-sm">clear</span>
                <span>Reset Pin</span>
            </button>
        </div>
    </div>

    @if ($showToggle)
        <label class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 cursor-pointer">
            <input
                type="checkbox"
                name="tampilkan_di_radar"
                value="1"
                x-model="showInRadar"
                class="mt-0.5 h-4 w-4 rounded border-stone-300 text-[#13391b] focus:ring-[#13391b]"
            />
            <div class="text-xs">
                <span class="block font-bold text-[#13391b]">Tampilkan unit ini di Radar Penunjuk Arah AR</span>
                <span class="block text-stone-600 mt-0.5">Jika diaktifkan dan disetujui Admin Pokdarwis, wisatawan dapat melihat arah kompas AR menuju homestay ini dan langsung memesan kamar.</span>
            </div>
        </label>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="coord_latitude" class="label">Latitude @if(! $showToggle)<span class="text-red-500">*</span>@endif</label>
            <input
                id="coord_latitude"
                type="text"
                inputmode="decimal"
                name="latitude"
                x-model="lat"
                @change="syncFromInputs()"
                placeholder="Contoh: -7.3264500"
                class="field font-mono text-xs @error('latitude') field-error @enderror"
                @if(! $showToggle) required @endif
            />
            @error('latitude')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="coord_longitude" class="label">Longitude @if(! $showToggle)<span class="text-red-500">*</span>@endif</label>
            <input
                id="coord_longitude"
                type="text"
                inputmode="decimal"
                name="longitude"
                x-model="lng"
                @change="syncFromInputs()"
                placeholder="Contoh: 109.2298500"
                class="field font-mono text-xs @error('longitude') field-error @enderror"
                @if(! $showToggle) required @endif
            />
            @error('longitude')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($showRadarMeta)
        <div class="grid gap-4 sm:grid-cols-3 pt-1">
            <div>
                <label for="radar_kategori" class="label">Kategori di Radar AR</label>
                <select id="radar_kategori" name="radar_kategori" class="field text-xs">
                    @foreach (['Homestay', 'Villa', 'Cottage', 'Guest House', 'Resort / Cabin'] as $cat)
                        <option value="{{ $cat }}" @selected(old('radar_kategori', $radarKategori ?? 'Homestay') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="radar_kecamatan" class="label">Kecamatan</label>
                <input
                    id="radar_kecamatan"
                    type="text"
                    name="radar_kecamatan"
                    value="{{ old('radar_kecamatan', $radarKecamatan ?? '') }}"
                    placeholder="Contoh: BATURRADEN"
                    class="field text-xs"
                />
            </div>
            <div>
                <label for="radar_desa" class="label">Desa Wisata</label>
                <input
                    id="radar_desa"
                    type="text"
                    name="radar_desa"
                    value="{{ old('radar_desa', $radarDesa ?? '') }}"
                    placeholder="Contoh: KARANGSALAM"
                    class="field text-xs"
                />
            </div>
        </div>
    @endif

    <div>
        <div class="flex items-center justify-between text-[11px] text-stone-500 mb-2">
            <span class="flex items-center gap-1 font-semibold">
                <span class="material-symbols-outlined text-sm text-[#ea580c]">touch_app</span>
                <span>Klik titik lokasi homestay di peta Banyumas (atau geser pin biru):</span>
            </span>
            <span class="font-mono text-stone-400" x-text="lat && lng ? `${lat}, ${lng}` : 'Belum ada pin'"></span>
        </div>
        <div id="{{ $mapId }}" class="h-64 w-full rounded-2xl border border-stone-200 bg-stone-100 overflow-hidden shadow-inner"></div>
    </div>
</div>
