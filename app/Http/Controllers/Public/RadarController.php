<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ArShelter;
use App\Services\RadarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RadarController extends Controller
{
    public const PRESETS = RadarService::PRESETS;

    public function __construct(private readonly RadarService $radarService)
    {
    }

    public function index(Request $request): View
    {
        $defaultPreset = self::PRESETS['baturraden'];

        $shelters = $this->radarService->getPublicShelters([
            'lat' => $defaultPreset['lat'],
            'lng' => $defaultPreset['lng'],
        ]);

        // Support deep linking via ?target={id_shelter} or ?homestay_id={id_homestay}
        $initialTargetId = null;
        if ($request->filled('target')) {
            $target = ArShelter::aktif()->find((int) $request->query('target'));
            $initialTargetId = $target?->id_shelter;
        } elseif ($request->filled('homestay_id')) {
            $target = ArShelter::aktif()->where('id_homestay', (int) $request->query('homestay_id'))->first();
            $initialTargetId = $target?->id_shelter;
        }

        $categories = RadarService::CATEGORIES;
        $presets = array_values(self::PRESETS);

        $stats = [
            'total' => $shelters->count(),
            'bookable' => $shelters->where('bisa_booking', true)->count(),
            'landmarks' => $shelters->where('tipe_shelter', 'pos_wisata')->count(),
        ];

        return view('public.radar-ar', compact(
            'shelters',
            'categories',
            'presets',
            'initialTargetId',
            'stats'
        ));
    }

    public function api(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'tipe' => ['nullable', 'string', 'max:30'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:100'],
            'radius' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'booking_only' => ['nullable', 'boolean'],
            'mitra_only' => ['nullable', 'boolean'],
        ]);

        $shelters = $this->radarService->getPublicShelters($validated);

        return response()->json([
            'status' => 'success',
            'user_location' => [
                'lat' => (float) $validated['lat'],
                'lng' => (float) $validated['lng'],
            ],
            'stats' => [
                'total' => $shelters->count(),
                'bookable' => $shelters->where('bisa_booking', true)->count(),
                'landmarks' => $shelters->where('tipe_shelter', 'pos_wisata')->count(),
            ],
            'total' => $shelters->count(),
            'data' => $shelters,
        ]);
    }

    public function show(Request $request, ArShelter $shelter): JsonResponse
    {
        abort_unless($shelter->is_aktif, 404);

        $validated = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $shelter->load(['homestay.kamar', 'homestay.pemilik']);

        $userLat = isset($validated['lat']) ? (float) $validated['lat'] : null;
        $userLng = isset($validated['lng']) ? (float) $validated['lng'] : null;

        return response()->json([
            'status' => 'success',
            'data' => $this->radarService->formatShelter($shelter, $userLat, $userLng),
            'nearby' => $this->radarService->getNearbyShelters($shelter, 3),
        ]);
    }
}
