<?php

namespace App\Http\Controllers\Pemilik;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pemilik\StoreHomestayRequest;
use App\Models\Fasilitas;
use App\Models\Homestay;
use App\Services\RadarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomestayController extends Controller
{
    public function index(Request $request): View
    {
        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();
        $q = $request->query('q');
        $status = $request->query('status');

        $query = $pemilik->homestay()
            ->with('fasilitas')
            ->withCount(['kamar', 'paket'])
            ->when($q, function ($builder, $q) {
                $builder->where(function ($sub) use ($q) {
                    $sub->where('nama_homestay', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->when($status, function ($builder, $status) {
                $builder->where('status_verifikasi', $status);
            })
            ->orderByDesc('id_homestay');

        $homestays = $query->paginate(9)->withQueryString();

        $allHomestays = $pemilik->homestay()->withCount('kamar')->get();
        $stats = [
            'total' => $allHomestays->count(),
            'disetujui' => $allHomestays->where('status_verifikasi', StatusVerifikasi::Disetujui)->count(),
            'menunggu' => $allHomestays->where('status_verifikasi', StatusVerifikasi::Menunggu)->count(),
            'ditolak' => $allHomestays->where('status_verifikasi', StatusVerifikasi::Ditolak)->count(),
            'total_kamar' => $allHomestays->sum('kamar_count'),
        ];

        return view('pemilik.homestay.index', compact('homestays', 'stats', 'q', 'status'));
    }

    public function create(): View
    {
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('pemilik.homestay.create', compact('fasilitas'));
    }

    public function store(StoreHomestayRequest $request, RadarService $radarService): RedirectResponse
    {
        $validated = $request->validated();
        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();

        $homestay = DB::transaction(function () use ($validated, $pemilik, $request, $radarService) {
            $lat = isset($validated['latitude']) && $validated['latitude'] !== null ? (float) $validated['latitude'] : null;
            $lng = isset($validated['longitude']) && $validated['longitude'] !== null ? (float) $validated['longitude'] : null;

            $homestay = Homestay::create([
                'id_pemilik' => $pemilik->id_pemilik,
                'nama_homestay' => $validated['nama_homestay'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'latitude' => $lat,
                'longitude' => $lng,
                'nama_bank' => $this->nullableTrim($validated['nama_bank'] ?? null),
                'nomor_rekening' => $this->nullableTrim($validated['nomor_rekening'] ?? null),
                'atas_nama_rekening' => $this->nullableTrim($validated['atas_nama_rekening'] ?? null),
                'nomor_ewallet' => $this->nullableTrim($validated['nomor_ewallet'] ?? null),
                'status_verifikasi' => StatusVerifikasi::Menunggu->value,
            ]);

            $homestay->fasilitas()->sync($validated['fasilitas'] ?? []);

            $radarService->syncHomestayToShelter(
                $homestay,
                $lat,
                $lng,
                $request->boolean('tampilkan_di_radar'),
                [
                    'kategori' => $validated['radar_kategori'] ?? 'Homestay',
                    'kecamatan' => $validated['radar_kecamatan'] ?? null,
                    'desa' => $validated['radar_desa'] ?? null,
                ]
            );

            return $homestay;
        });

        return redirect()
            ->route('pemilik.homestay.index')
            ->with('success', 'Homestay "'.$homestay->nama_homestay.'" berhasil diajukan. Admin Pokdarwis akan segera memverifikasinya.');
    }

    public function edit(Homestay $homestay): View
    {
        $this->authorize('update', $homestay);

        $homestay->load(['fasilitas', 'arShelter']);
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();
        $selectedFacilities = $homestay->fasilitas->pluck('id_fasilitas')->all();

        return view('pemilik.homestay.edit', compact('homestay', 'fasilitas', 'selectedFacilities'));
    }

    public function update(StoreHomestayRequest $request, Homestay $homestay, RadarService $radarService): RedirectResponse
    {
        $this->authorize('update', $homestay);

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $homestay, $request, $radarService) {
            $lat = isset($validated['latitude']) && $validated['latitude'] !== null ? (float) $validated['latitude'] : null;
            $lng = isset($validated['longitude']) && $validated['longitude'] !== null ? (float) $validated['longitude'] : null;

            $data = [
                'nama_homestay' => $validated['nama_homestay'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'latitude' => $lat,
                'longitude' => $lng,
                'nama_bank' => $this->nullableTrim($validated['nama_bank'] ?? null),
                'nomor_rekening' => $this->nullableTrim($validated['nomor_rekening'] ?? null),
                'atas_nama_rekening' => $this->nullableTrim($validated['atas_nama_rekening'] ?? null),
                'nomor_ewallet' => $this->nullableTrim($validated['nomor_ewallet'] ?? null),
            ];

            if ($homestay->status_verifikasi === StatusVerifikasi::Ditolak) {
                $data['status_verifikasi'] = StatusVerifikasi::Menunggu->value;
            }

            $homestay->update($data);
            $homestay->fasilitas()->sync($validated['fasilitas'] ?? []);

            $radarService->syncHomestayToShelter(
                $homestay->fresh(),
                $lat,
                $lng,
                $request->boolean('tampilkan_di_radar'),
                [
                    'kategori' => $validated['radar_kategori'] ?? 'Homestay',
                    'kecamatan' => $validated['radar_kecamatan'] ?? null,
                    'desa' => $validated['radar_desa'] ?? null,
                ]
            );
        });

        return redirect()
            ->route('pemilik.homestay.index')
            ->with('success', 'Data homestay "'.$homestay->nama_homestay.'" berhasil diperbarui.');
    }

    public function destroy(Homestay $homestay): RedirectResponse
    {
        $this->authorize('delete', $homestay);

        if ($homestay->booking()->exists()) {
            return back()->with('error', 'Homestay tidak dapat dihapus karena memiliki riwayat pemesanan atau keuangan.');
        }

        DB::transaction(function () use ($homestay) {
            $homestay->fasilitas()->detach();
            $homestay->paket()->delete();
            $homestay->kamar()->delete();
            $homestay->delete();
        });

        return redirect()
            ->route('pemilik.homestay.index')
            ->with('success', 'Homestay "'.$homestay->nama_homestay.'" berhasil dihapus.');
    }

    private function nullableTrim(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
