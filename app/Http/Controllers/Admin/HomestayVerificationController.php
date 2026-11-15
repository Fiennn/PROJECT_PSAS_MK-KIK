<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Homestay;
use App\Models\PemilikHomestay;
use App\Services\RadarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomestayVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_column(StatusVerifikasi::cases(), 'value'))],
        ]);

        $stats = [
            'total' => Homestay::count(),
            'disetujui' => Homestay::where('status_verifikasi', StatusVerifikasi::Disetujui->value)->count(),
            'menunggu' => Homestay::where('status_verifikasi', StatusVerifikasi::Menunggu->value)->count(),
            'ditolak' => Homestay::where('status_verifikasi', StatusVerifikasi::Ditolak->value)->count(),
        ];

        $homestays = Homestay::query()
            ->with(['pemilik', 'fasilitas'])
            ->withCount(['kamar', 'paket'])
            ->when($filters['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('nama_homestay', 'like', '%'.$keyword.'%')
                        ->orWhere('alamat', 'like', '%'.$keyword.'%')
                        ->orWhereHas('pemilik', fn ($relation) => $relation->where('nama_pemilik', 'like', '%'.$keyword.'%'));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status_verifikasi', $status))
            ->orderByRaw("FIELD(status_verifikasi, 'menunggu', 'ditolak', 'disetujui')")
            ->orderByDesc('id_homestay')
            ->paginate(10)
            ->withQueryString();

        return view('admin.homestay.index', compact('homestays', 'filters', 'stats'));
    }

    public function create(): View
    {
        $pemilikList = PemilikHomestay::with('user')->orderBy('nama_pemilik')->get();
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('admin.homestay.create', compact('pemilikList', 'fasilitas'));
    }

    public function store(Request $request, RadarService $radarService): RedirectResponse
    {
        $validated = $this->validateHomestayPayload($request);

        $homestay = DB::transaction(function () use ($validated, $request, $radarService) {
            $lat = isset($validated['latitude']) && $validated['latitude'] !== null ? (float) $validated['latitude'] : null;
            $lng = isset($validated['longitude']) && $validated['longitude'] !== null ? (float) $validated['longitude'] : null;

            $homestay = Homestay::create([
                'id_pemilik' => $validated['id_pemilik'],
                'nama_homestay' => $validated['nama_homestay'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'latitude' => $lat,
                'longitude' => $lng,
                'nama_bank' => $this->nullableTrim($validated['nama_bank'] ?? null),
                'nomor_rekening' => $this->nullableTrim($validated['nomor_rekening'] ?? null),
                'atas_nama_rekening' => $this->nullableTrim($validated['atas_nama_rekening'] ?? null),
                'nomor_ewallet' => $this->nullableTrim($validated['nomor_ewallet'] ?? null),
                'status_verifikasi' => $validated['status_verifikasi'],
            ]);

            if (! empty($validated['fasilitas'])) {
                $homestay->fasilitas()->sync($validated['fasilitas']);
            }

            $radarService->syncHomestayToShelter(
                $homestay,
                $lat,
                $lng,
                $request->boolean('tampilkan_di_radar')
            );

            return $homestay;
        });

        return redirect()
            ->route('admin.homestay.show', $homestay)
            ->with('success', 'Homestay "'.$homestay->nama_homestay.'" berhasil ditambahkan oleh Admin Pokdarwis.');
    }

    public function show(Homestay $homestay): View
    {
        $homestay->load(['pemilik.user', 'fasilitas', 'kamar', 'paket', 'arShelter']);
        $bookingCount = $homestay->booking()->count();
        $totalPendapatan = $homestay->booking()->whereIn('booking.status', ['dikonfirmasi', 'selesai'])->sum('booking.total_harga');

        return view('admin.homestay.show', compact('homestay', 'bookingCount', 'totalPendapatan'));
    }

    public function edit(Homestay $homestay): View
    {
        $homestay->load(['pemilik', 'fasilitas', 'arShelter']);
        $pemilikList = PemilikHomestay::with('user')->orderBy('nama_pemilik')->get();
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();
        $selectedFacilities = $homestay->fasilitas->pluck('id_fasilitas')->all();

        return view('admin.homestay.edit', compact('homestay', 'pemilikList', 'fasilitas', 'selectedFacilities'));
    }

    public function update(Request $request, Homestay $homestay, RadarService $radarService): RedirectResponse
    {
        $validated = $this->validateHomestayPayload($request);

        DB::transaction(function () use ($validated, $homestay, $request, $radarService) {
            $lat = isset($validated['latitude']) && $validated['latitude'] !== null ? (float) $validated['latitude'] : null;
            $lng = isset($validated['longitude']) && $validated['longitude'] !== null ? (float) $validated['longitude'] : null;

            $homestay->update([
                'id_pemilik' => $validated['id_pemilik'],
                'nama_homestay' => $validated['nama_homestay'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'latitude' => $lat,
                'longitude' => $lng,
                'nama_bank' => $this->nullableTrim($validated['nama_bank'] ?? null),
                'nomor_rekening' => $this->nullableTrim($validated['nomor_rekening'] ?? null),
                'atas_nama_rekening' => $this->nullableTrim($validated['atas_nama_rekening'] ?? null),
                'nomor_ewallet' => $this->nullableTrim($validated['nomor_ewallet'] ?? null),
                'status_verifikasi' => $validated['status_verifikasi'],
            ]);

            $homestay->fasilitas()->sync($validated['fasilitas'] ?? []);

            $radarService->syncHomestayToShelter(
                $homestay->fresh(),
                $lat,
                $lng,
                $request->boolean('tampilkan_di_radar')
            );
        });

        return redirect()
            ->route('admin.homestay.show', $homestay)
            ->with('success', 'Perubahan data homestay "'.$homestay->nama_homestay.'" berhasil disimpan.');
    }

    public function destroy(Homestay $homestay): RedirectResponse
    {
        if ($homestay->booking()->exists()) {
            return redirect()
                ->route('admin.homestay.show', $homestay)
                ->with('error', 'Homestay "'.$homestay->nama_homestay.'" memiliki riwayat transaksi/booking dan tidak dapat dihapus. Anda dapat mengubah statusnya menjadi "ditolak" untuk menonaktifkannya dari katalog.');
        }

        $nama = $homestay->nama_homestay;

        DB::transaction(function () use ($homestay) {
            $homestay->fasilitas()->detach();
            $homestay->kamar()->delete();
            $homestay->paket()->delete();
            $homestay->delete();
        });

        return redirect()
            ->route('admin.homestay.index')
            ->with('success', 'Homestay "'.$nama.'" berhasil dihapus dari sistem.');
    }

    public function approve(Homestay $homestay, RadarService $radarService): RedirectResponse
    {
        $homestay->update(['status_verifikasi' => StatusVerifikasi::Disetujui->value]);
        $radarService->syncStatusFromHomestay($homestay->fresh());

        return redirect()
            ->route('admin.homestay.show', $homestay)
            ->with('success', 'Homestay '.$homestay->nama_homestay.' berhasil disetujui dan tampil di katalog.');
    }

    public function reject(Homestay $homestay, RadarService $radarService): RedirectResponse
    {
        $homestay->update(['status_verifikasi' => StatusVerifikasi::Ditolak->value]);
        $radarService->syncStatusFromHomestay($homestay->fresh());

        return redirect()
            ->route('admin.homestay.show', $homestay)
            ->with('success', 'Homestay '.$homestay->nama_homestay.' ditolak. Pemilik dapat memperbaiki data dan mengajukan ulang.');
    }

    private function validateHomestayPayload(Request $request): array
    {
        return $request->validate([
            'id_pemilik' => ['required', 'exists:pemilik_homestay,id_pemilik'],
            'nama_homestay' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'latitude' => ['nullable', 'required_if:tampilkan_di_radar,1', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_if:tampilkan_di_radar,1', 'numeric', 'between:-180,180'],
            'tampilkan_di_radar' => ['nullable', 'boolean'],
            'nama_bank' => ['nullable', 'string', 'max:60'],
            'nomor_rekening' => ['nullable', 'string', 'max:50'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'nomor_ewallet' => ['nullable', 'string', 'max:50'],
            'status_verifikasi' => ['required', Rule::in(array_column(StatusVerifikasi::cases(), 'value'))],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,id_fasilitas'],
        ], [
            'id_pemilik.required' => 'Pilih pemilik homestay warga.',
            'id_pemilik.exists' => 'Pemilik homestay yang dipilih tidak valid.',
            'nama_homestay.required' => 'Nama homestay wajib diisi.',
            'deskripsi.required' => 'Deskripsi homestay wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'status_verifikasi.required' => 'Status verifikasi wajib ditentukan.',
            'latitude.required_if' => 'Isi koordinat latitude jika diaktifkan di Radar AR.',
            'longitude.required_if' => 'Isi koordinat longitude jika diaktifkan di Radar AR.',
        ]);
    }

    private function nullableTrim(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
