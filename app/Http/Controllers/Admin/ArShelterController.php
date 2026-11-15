<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\ArShelter;
use App\Models\Homestay;
use App\Services\RadarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArShelterController extends Controller
{
    public function __construct(private readonly RadarService $radarService)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif', 'linked'])],
        ]);

        $stats = [
            'total' => ArShelter::count(),
            'aktif' => ArShelter::where('is_aktif', true)->count(),
            'linked' => ArShelter::whereNotNull('id_homestay')->count(),
            'landmarks' => ArShelter::where('tipe_shelter', 'pos_wisata')->count(),
        ];

        $shelters = ArShelter::query()
            ->with('homestay')
            ->when($filters['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('alamat', 'like', "%{$keyword}%")
                        ->orWhere('desa', 'like', "%{$keyword}%")
                        ->orWhere('kecamatan', 'like', "%{$keyword}%")
                        ->orWhere('kode_shelter', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['kategori'] ?? null, fn ($q, $cat) => $q->where('kategori', $cat))
            ->when($filters['status'] ?? null, function ($q, $status) {
                match ($status) {
                    'aktif' => $q->where('is_aktif', true),
                    'nonaktif' => $q->where('is_aktif', false),
                    'linked' => $q->whereNotNull('id_homestay'),
                    default => null,
                };
            })
            ->orderByDesc('is_aktif')
            ->orderByDesc('id_shelter')
            ->paginate(12)
            ->withQueryString();

        $categories = RadarService::CATEGORIES;

        return view('admin.radar.index', compact('shelters', 'filters', 'stats', 'categories'));
    }

    public function create(): View
    {
        $homestays = $this->availableHomestaysForLinking();
        $categories = RadarService::CATEGORIES;
        $types = RadarService::TYPES;

        return view('admin.radar.create', compact('homestays', 'categories', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateShelter($request);

        $validated['tipe_shelter'] = $validated['kategori'] === 'Pos Pokdarwis & Wisata'
            ? 'pos_wisata'
            : ($validated['tipe_shelter'] ?? 'penginapan');

        if (empty($validated['kode_shelter'])) {
            $prefix = $validated['tipe_shelter'] === 'pos_wisata' ? 'POS' : 'SHL';
            $validated['kode_shelter'] = $this->radarService->generateUniqueCode($prefix);
        }

        $validated['kecamatan'] = strtoupper($validated['kecamatan']);
        $validated['desa'] = strtoupper($validated['desa']);
        $validated['is_mitra_pokdarwis'] = $request->boolean('is_mitra_pokdarwis', true);
        $validated['is_aktif'] = $request->boolean('is_aktif', true);

        $shelter = ArShelter::create($validated);

        if ($shelter->id_homestay) {
            Homestay::where('id_homestay', $shelter->id_homestay)->update([
                'latitude' => $shelter->latitude,
                'longitude' => $shelter->longitude,
            ]);
        }

        return redirect()
            ->route('admin.radar.index')
            ->with('success', 'Titik Radar AR "'.$shelter->nama.'" berhasil ditambahkan.');
    }

    public function edit(ArShelter $shelter): View
    {
        $homestays = $this->availableHomestaysForLinking($shelter->id_homestay);
        $categories = RadarService::CATEGORIES;
        $types = RadarService::TYPES;

        return view('admin.radar.edit', compact('shelter', 'homestays', 'categories', 'types'));
    }

    public function update(Request $request, ArShelter $shelter): RedirectResponse
    {
        $validated = $this->validateShelter($request, $shelter);

        $validated['tipe_shelter'] = $validated['kategori'] === 'Pos Pokdarwis & Wisata'
            ? 'pos_wisata'
            : ($validated['tipe_shelter'] ?? 'penginapan');
        $validated['kecamatan'] = strtoupper($validated['kecamatan']);
        $validated['desa'] = strtoupper($validated['desa']);
        $validated['is_mitra_pokdarwis'] = $request->boolean('is_mitra_pokdarwis');
        $validated['is_aktif'] = $request->boolean('is_aktif');

        $shelter->update($validated);

        if ($shelter->id_homestay) {
            Homestay::where('id_homestay', $shelter->id_homestay)->update([
                'latitude' => $shelter->latitude,
                'longitude' => $shelter->longitude,
            ]);
        }

        return redirect()
            ->route('admin.radar.index')
            ->with('success', 'Titik Radar AR "'.$shelter->nama.'" berhasil diperbarui.');
    }

    public function toggleStatus(ArShelter $shelter): RedirectResponse
    {
        $shelter->update(['is_aktif' => ! $shelter->is_aktif]);

        $label = $shelter->is_aktif ? 'diaktifkan di Radar AR.' : 'dinonaktifkan sementara dari Radar AR.';

        return back()->with('success', 'Titik "'.$shelter->nama.'" berhasil '.$label);
    }

    public function destroy(ArShelter $shelter): RedirectResponse
    {
        $name = $shelter->nama;
        $shelter->delete();

        return redirect()
            ->route('admin.radar.index')
            ->with('success', 'Titik Radar AR "'.$name.'" berhasil dihapus.');
    }

    private function availableHomestaysForLinking(?int $currentHomestayId = null)
    {
        return Homestay::query()
            ->where('status_verifikasi', StatusVerifikasi::Disetujui->value)
            ->where(function ($q) use ($currentHomestayId) {
                $q->whereDoesntHave('arShelter');
                if ($currentHomestayId) {
                    $q->orWhere('id_homestay', $currentHomestayId);
                }
            })
            ->orderBy('nama_homestay')
            ->get();
    }

    private function validateShelter(Request $request, ?ArShelter $shelter = null): array
    {
        return $request->validate([
            'id_homestay' => [
                'nullable',
                'exists:homestay,id_homestay',
                Rule::unique('ar_shelters', 'id_homestay')->ignore($shelter?->id_shelter, 'id_shelter'),
            ],
            'kode_shelter' => [
                'nullable',
                'string',
                'max:32',
                Rule::unique('ar_shelters', 'kode_shelter')->ignore($shelter?->id_shelter, 'id_shelter'),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(RadarService::CATEGORIES)],
            'tipe_shelter' => ['nullable', Rule::in(array_keys(RadarService::TYPES))],
            'kecamatan' => ['required', 'string', 'max:100'],
            'desa' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:1000'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'elevasi_mdpl' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'no_hp' => ['nullable', 'string', 'max:50'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'jam_operasional' => ['nullable', 'string', 'max:100'],
        ], [
            'id_homestay.unique' => 'Homestay ini sudah terhubung dengan titik Radar AR lain.',
            'kode_shelter.unique' => 'Kode shelter sudah digunakan titik lain.',
            'nama.required' => 'Nama shelter atau homestay wajib diisi.',
            'kategori.required' => 'Kategori shelter wajib dipilih.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'desa.required' => 'Desa wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'latitude.required' => 'Koordinat latitude wajib ditentukan.',
            'longitude.required' => 'Koordinat longitude wajib ditentukan.',
        ]);
    }
}
