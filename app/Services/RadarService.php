<?php

namespace App\Services;

use App\Enums\StatusKamar;
use App\Enums\StatusVerifikasi;
use App\Models\ArShelter;
use App\Models\Homestay;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class RadarService
{
    /**
     * Presets for GPS simulation (desktop/classroom testing & quick jump).
     */
    public const PRESETS = [
        'baturraden' => [
            'key' => 'baturraden',
            'label' => 'Kawasan Wisata Baturraden',
            'lat' => -7.3150000,
            'lng' => 109.2280000,
            'desc' => 'Lereng Gunung Slamet & Desa Ketenger',
        ],
        'purwokerto' => [
            'key' => 'purwokerto',
            'label' => 'Alun-Alun Purwokerto',
            'lat' => -7.4243000,
            'lng' => 109.2302000,
            'desc' => 'Pusat Kota & Stasiun Purwokerto',
        ],
        'limpakuwus' => [
            'key' => 'limpakuwus',
            'label' => 'Hutan Pinus Limpakuwus',
            'lat' => -7.3070000,
            'lng' => 109.2508000,
            'desc' => 'Wisata Alam Pinus Kec. Sumbang',
        ],
        'cipendok' => [
            'key' => 'cipendok',
            'label' => 'Curug Cipendok & Menggala',
            'lat' => -7.3459000,
            'lng' => 109.1285000,
            'desc' => 'Perbukitan Karangtengah Kec. Cilongok',
        ],
        'banyumas' => [
            'key' => 'banyumas',
            'label' => 'Kota Lama Banyumas',
            'lat' => -7.5125000,
            'lng' => 109.2937000,
            'desc' => 'Kawasan Bersejarah Sudagaran Banyumas',
        ],
    ];

    public const CATEGORIES = [
        'Homestay',
        'Villa',
        'Cottage',
        'Guest House',
        'Resort / Cabin',
        'Pos Pokdarwis & Wisata',
    ];

    public const TYPES = [
        'penginapan' => 'Unit Penginapan',
        'pos_wisata' => 'Pos Pokdarwis & Wisata',
    ];

    /**
     * Query active shelters for public AR Radar, enriched with distance, bearing, ETA, and booking metadata.
     *
     * @param  array{lat?: float|null, lng?: float|null, kategori?: string|null, tipe?: string|null, radius?: float|null, q?: string|null, kecamatan?: string|null, booking_only?: bool, mitra_only?: bool}  $filters
     */
    public function getPublicShelters(array $filters = []): Collection
    {
        $userLat = isset($filters['lat']) && $filters['lat'] !== null ? (float) $filters['lat'] : null;
        $userLng = isset($filters['lng']) && $filters['lng'] !== null ? (float) $filters['lng'] : null;
        $radius = isset($filters['radius']) && $filters['radius'] > 0 ? (float) $filters['radius'] : null;
        $kategori = $filters['kategori'] ?? null;
        $tipe = $filters['tipe'] ?? null;
        $kecamatan = $filters['kecamatan'] ?? null;
        $keyword = isset($filters['q']) ? trim((string) $filters['q']) : null;
        $bookingOnly = ! empty($filters['booking_only']);
        $mitraOnly = ! empty($filters['mitra_only']);

        $query = ArShelter::query()
            ->aktif()
            ->with([
                'homestay' => fn ($q) => $q->with([
                    'kamar' => fn ($kq) => $kq->where('status', StatusKamar::Tersedia->value),
                    'pemilik',
                ]),
            ])
            ->when($kategori && $kategori !== 'all', fn ($q) => $q->where('kategori', $kategori))
            ->when($tipe && $tipe !== 'all', fn ($q) => $q->where('tipe_shelter', $tipe))
            ->when($kecamatan && $kecamatan !== 'all', fn ($q) => $q->where('kecamatan', $kecamatan))
            ->when($mitraOnly, fn ($q) => $q->where('is_mitra_pokdarwis', true))
            ->when($keyword, function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('desa', 'like', "%{$keyword}%")
                        ->orWhere('kecamatan', 'like', "%{$keyword}%")
                        ->orWhere('alamat', 'like', "%{$keyword}%")
                        ->orWhere('kode_shelter', 'like', "%{$keyword}%");
                });
            });

        $collection = $query->get()
            ->map(fn (ArShelter $shelter) => $this->formatShelter($shelter, $userLat, $userLng))
            ->when($bookingOnly, fn ($c) => $c->filter(fn (array $item) => $item['bisa_booking']))
            ->when($radius !== null && $userLat !== null && $userLng !== null, function ($c) use ($radius) {
                return $c->filter(fn (array $item) => $item['jarak_km'] !== null && $item['jarak_km'] <= $radius);
            });

        if ($userLat !== null && $userLng !== null) {
            return $collection->sortBy([
                ['jarak_km', 'asc'],
                ['nama', 'asc'],
            ])->values();
        }

        return $collection->sortBy([
            ['bisa_booking', 'desc'],
            ['nama', 'asc'],
        ])->values();
    }

    /**
     * Format single shelter with optional user coordinates, ETA, and linked Homestay details.
     */
    public function formatShelter(ArShelter $shelter, ?float $userLat = null, ?float $userLng = null): array
    {
        $rawPhone = $shelter->no_hp ?: $shelter->no_telepon;
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $rawPhone);
        if (str_starts_with($cleanPhone, '08')) {
            $cleanPhone = '628'.substr($cleanPhone, 2);
        }

        $hasCoords = $userLat !== null && $userLng !== null;
        $distKm = $hasCoords ? $shelter->distanceTo($userLat, $userLng) : null;
        $bearing = $hasCoords ? $shelter->bearingFrom($userLat, $userLng) : null;
        $travel = $distKm !== null ? $this->estimateTravelTimes($distKm) : ['walk_min' => null, 'ride_min' => null, 'label' => null];

        $linkedHomestay = $shelter->homestay;
        $isBookable = $linkedHomestay && $linkedHomestay->status_verifikasi === StatusVerifikasi::Disetujui;

        $availableRooms = $isBookable
            ? $linkedHomestay->kamar->where('status', StatusKamar::Tersedia)
            : collect();
        $minPrice = $availableRooms->isNotEmpty() ? (float) $availableRooms->min('harga_per_malam') : null;

        if (! $cleanPhone && $isBookable && $linkedHomestay->pemilik?->no_hp) {
            $ownerPhone = preg_replace('/[^0-9]/', '', (string) $linkedHomestay->pemilik->no_hp);
            if (str_starts_with($ownerPhone, '08')) {
                $ownerPhone = '628'.substr($ownerPhone, 2);
            }
            $cleanPhone = $ownerPhone;
            $rawPhone = $linkedHomestay->pemilik->no_hp;
        }

        return [
            'id' => $shelter->id_shelter,
            'kode_shelter' => $shelter->kode_shelter ?: sprintf('SHL-%03d', $shelter->id_shelter),
            'nama' => $shelter->nama,
            'kategori' => $shelter->kategori,
            'tipe_shelter' => $shelter->tipe_shelter ?: 'penginapan',
            'kecamatan' => $shelter->kecamatan,
            'desa' => $shelter->desa,
            'alamat' => $shelter->alamat,
            'deskripsi' => $shelter->deskripsi,
            'lat' => (float) $shelter->latitude,
            'lng' => (float) $shelter->longitude,
            'elevasi_mdpl' => $shelter->elevasi_mdpl,
            'no_hp' => $rawPhone,
            'instagram' => $shelter->instagram,
            'jam_operasional' => $shelter->jam_operasional ?: ($shelter->tipe_shelter === 'pos_wisata' ? '07.00 - 17.00 WIB' : 'Check-in 14.00 / Check-out 12.00 WIB'),
            'is_mitra' => (bool) $shelter->is_mitra_pokdarwis,
            'is_aktif' => (bool) $shelter->is_aktif,
            'jarak_km' => $distKm,
            'jarak_teks' => $distKm !== null
                ? ($distKm < 1 ? round($distKm * 1000).' m' : number_format($distKm, 1, ',', '.').' km')
                : null,
            'bearing' => $bearing,
            'arah_mata_angin' => $bearing !== null ? $this->cardinalDirection($bearing) : null,
            'estimasi_jalan_kaki' => $travel['walk_min'],
            'estimasi_kendaraan' => $travel['ride_min'],
            'estimasi_teks' => $travel['label'],
            'maps_url' => 'https://www.google.com/maps/dir/?api=1&destination='.$shelter->latitude.','.$shelter->longitude,
            'wa_url' => $cleanPhone ? 'https://wa.me/'.$cleanPhone.'?text='.urlencode("Halo {$shelter->nama}, saya melihat lokasi Anda di Radar AR HomeStay Go dan ingin bertanya informasi kunjungan/kamar.") : null,
            'bisa_booking' => $isBookable,
            'homestay_id' => $isBookable ? $linkedHomestay->id_homestay : null,
            'homestay_url' => $isBookable ? route('homestay.show', $linkedHomestay) : null,
            'kamar_tersedia_count' => $availableRooms->count(),
            'harga_mulai' => $minPrice,
            'harga_mulai_teks' => $minPrice !== null ? 'Rp '.number_format($minPrice, 0, ',', '.').'/malam' : null,
        ];
    }

    /**
     * Get nearby active shelters relative to a given shelter target.
     */
    public function getNearbyShelters(ArShelter $target, int $limit = 3): Collection
    {
        return ArShelter::query()
            ->aktif()
            ->where('id_shelter', '!=', $target->id_shelter)
            ->with(['homestay.kamar', 'homestay.pemilik'])
            ->get()
            ->map(fn (ArShelter $item) => $this->formatShelter($item, (float) $target->latitude, (float) $target->longitude))
            ->sortBy('jarak_km')
            ->take($limit)
            ->values();
    }

    /**
     * Synchronize a Homestay record with an ArShelter entry when coordinates are provided.
     *
     * @param  array{kategori?: string|null, kecamatan?: string|null, desa?: string|null}  $extra
     */
    public function syncHomestayToShelter(
        Homestay $homestay,
        ?float $lat,
        ?float $lng,
        bool $showInRadar,
        array $extra = []
    ): ?ArShelter {
        $existing = $homestay->arShelter;

        if (! $showInRadar || $lat === null || $lng === null) {
            if ($existing) {
                $existing->update(['is_aktif' => false]);
            }

            return $existing;
        }

        $parsedLocation = $this->extractRegionFromAddress($homestay->alamat);
        $isApproved = $homestay->status_verifikasi === StatusVerifikasi::Disetujui;
        $homestay->loadMissing('pemilik');

        $payload = [
            'nama' => $homestay->nama_homestay,
            'kategori' => ! empty($extra['kategori']) ? $extra['kategori'] : ($existing?->kategori ?: 'Homestay'),
            'tipe_shelter' => 'penginapan',
            'kecamatan' => strtoupper(! empty($extra['kecamatan']) ? $extra['kecamatan'] : ($existing?->kecamatan ?: $parsedLocation['kecamatan'])),
            'desa' => strtoupper(! empty($extra['desa']) ? $extra['desa'] : ($existing?->desa ?: $parsedLocation['desa'])),
            'alamat' => $homestay->alamat,
            'deskripsi' => Str::limit(strip_tags($homestay->deskripsi), 240),
            'latitude' => $lat,
            'longitude' => $lng,
            'no_hp' => $homestay->pemilik?->no_hp ?? $existing?->no_hp,
            'is_mitra_pokdarwis' => true,
            'is_aktif' => $isApproved,
        ];

        if ($existing) {
            $existing->update($payload);

            return $existing;
        }

        $payload['id_homestay'] = $homestay->id_homestay;
        $payload['kode_shelter'] = $this->generateUniqueCode('HSG');

        return ArShelter::create($payload);
    }

    /**
     * Keep linked ArShelter active status synced whenever Homestay verification status changes.
     */
    public function syncStatusFromHomestay(Homestay $homestay): void
    {
        $shelter = $homestay->arShelter;
        if (! $shelter) {
            return;
        }

        $shelter->update([
            'is_aktif' => $homestay->status_verifikasi === StatusVerifikasi::Disetujui,
        ]);
    }

    public function generateUniqueCode(string $prefix = 'SHL'): string
    {
        do {
            $code = strtoupper($prefix).'-'.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        } while (ArShelter::where('kode_shelter', $code)->exists());

        return $code;
    }

    public function cardinalDirection(float $bearing): string
    {
        $dirs = ['Utara', 'Timur Laut', 'Timur', 'Tenggara', 'Selatan', 'Barat Daya', 'Barat', 'Barat Laut'];
        $idx = (int) round((($bearing % 360) / 45)) % 8;

        return $dirs[$idx];
    }

    /**
     * Estimate walking (~4.5 km/h) and vehicle/motorbike (~28 km/h) travel minutes.
     *
     * @return array{walk_min: int, ride_min: int, label: string}
     */
    public function estimateTravelTimes(float $distanceKm): array
    {
        $walkMin = max(1, (int) ceil(($distanceKm / 4.5) * 60));
        $rideMin = max(1, (int) ceil(($distanceKm / 28.0) * 60));

        $label = $distanceKm <= 1.2
            ? "{$walkMin} mnt jalan kaki • {$rideMin} mnt motor"
            : "{$rideMin} mnt berkendara";

        return [
            'walk_min' => $walkMin,
            'ride_min' => $rideMin,
            'label' => $label,
        ];
    }

    /**
     * Extract reasonable Kecamatan & Desa defaults from a free-text address.
     *
     * @return array{kecamatan: string, desa: string}
     */
    private function extractRegionFromAddress(string $alamat): array
    {
        $kecamatan = 'BATURRADEN';
        $desa = 'DESA MITRA';

        if (preg_match('/kec(?:amatan)?\.?\s+([A-Za-z\s]+)/i', $alamat, $m)) {
            $kecamatan = trim(explode(',', $m[1])[0]);
        }
        if (preg_match('/desa\s+([A-Za-z\s]+)/i', $alamat, $m)) {
            $desa = trim(explode(',', $m[1])[0]);
        }

        return [
            'kecamatan' => Str::limit(strtoupper($kecamatan), 90, ''),
            'desa' => Str::limit(strtoupper($desa), 90, ''),
        ];
    }
}
