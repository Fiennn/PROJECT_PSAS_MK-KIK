<?php

namespace App\Http\Controllers\Public;

use App\Enums\StatusKamar;
use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaketWisataController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'durasi' => ['nullable', 'string', 'max:50'],
            'tema' => ['nullable', Rule::in(['alam', 'sawah', 'kuliner', 'budaya'])],
            'sort' => ['nullable', Rule::in(['termurah', 'termahal', 'terbaru'])],
        ]);

        $baseQuery = PaketWisata::query()
            ->whereHas('homestay', fn ($query) => $query->disetujui());

        $durations = (clone $baseQuery)
            ->whereNotNull('durasi')
            ->where('durasi', '!=', '')
            ->distinct()
            ->orderBy('durasi')
            ->pluck('durasi');

        $packages = (clone $baseQuery)
            ->with([
                'homestay' => fn ($query) => $query->withCount([
                    'kamar as kamar_tersedia_count' => fn ($q) => $q->where('status', StatusKamar::Tersedia->value),
                ]),
                'homestay.pemilik',
            ])
            ->when($filters['q'] ?? null, function ($query, string $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('nama_paket', 'like', '%'.$keyword.'%')
                        ->orWhere('deskripsi', 'like', '%'.$keyword.'%')
                        ->orWhereHas('homestay', function ($homestay) use ($keyword) {
                            $homestay->where('nama_homestay', 'like', '%'.$keyword.'%')
                                ->orWhere('alamat', 'like', '%'.$keyword.'%');
                        });
                });
            })
            ->when($filters['durasi'] ?? null, fn ($query, string $durasi) => $query->where('durasi', $durasi))
            ->when($filters['tema'] ?? null, function ($query, string $tema) {
                $map = [
                    'alam' => ['curug', 'air terjun', 'hutan', 'pinus', 'bukit', 'gunung'],
                    'sawah' => ['sawah', 'subak', 'terasering', 'trekking', 'kebun', 'tani'],
                    'kuliner' => ['memasak', 'masak', 'makan', 'kuliner', 'jamu', 'kopi'],
                    'budaya' => ['tenun', 'adat', 'desa', 'budaya', 'kerajinan', 'batik'],
                ];
                $keywords = $map[$tema] ?? [];
                if ($keywords !== []) {
                    $query->where(function ($sub) use ($keywords) {
                        foreach ($keywords as $word) {
                            $sub->orWhere('nama_paket', 'like', '%'.$word.'%')
                                ->orWhere('deskripsi', 'like', '%'.$word.'%');
                        }
                    });
                }
            })
            ->when(($filters['sort'] ?? 'terbaru') === 'termurah', fn ($query) => $query->orderBy('harga'))
            ->when(($filters['sort'] ?? 'terbaru') === 'termahal', fn ($query) => $query->orderByDesc('harga'))
            ->when(($filters['sort'] ?? 'terbaru') === 'terbaru', fn ($query) => $query->orderByDesc('id_paket'))
            ->paginate(12)
            ->withQueryString();

        return view('public.paket-index', compact('packages', 'filters', 'durations'));
    }

    public function show(PaketWisata $paket): View
    {
        $paket->load([
            'homestay' => fn ($query) => $query->with([
                'pemilik',
                'fasilitas',
                'arShelter',
                'kamar' => fn ($rooms) => $rooms->orderBy('harga_per_malam'),
            ]),
        ]);

        abort_unless($paket->homestay && $paket->homestay->status_verifikasi === StatusVerifikasi::Disetujui, 404);

        $relatedPackages = PaketWisata::query()
            ->whereKeyNot($paket->id_paket)
            ->whereHas('homestay', fn ($query) => $query->disetujui())
            ->with('homestay')
            ->orderByRaw('CASE WHEN id_homestay = ? THEN 0 ELSE 1 END', [$paket->id_homestay])
            ->orderByDesc('id_paket')
            ->limit(3)
            ->get();

        return view('public.paket-show', compact('paket', 'relatedPackages'));
    }
}
