<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusBooking;
use App\Enums\StatusPembayaran;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request, BookingService $bookingService): View
    {
        $bookingService->expireOverdueBookings();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_column(StatusPembayaran::cases(), 'value'))],
        ]);

        $payments = Pembayaran::query()
            ->with(['booking.wisatawan', 'booking.kamar.homestay'])
            ->when($filters['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->whereHas('booking.wisatawan', fn ($relation) => $relation->where('nama_wisatawan', 'like', '%'.$keyword.'%'))
                        ->orWhereHas('booking.kamar.homestay', fn ($relation) => $relation->where('nama_homestay', 'like', '%'.$keyword.'%'));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status_verifikasi', $status))
            ->orderByRaw("FIELD(status_verifikasi, 'menunggu', 'ditolak', 'terverifikasi')")
            ->orderByDesc('id_pembayaran')
            ->paginate(12)
            ->withQueryString();

        $allPayments = Pembayaran::all();
        $stats = [
            'total' => $allPayments->count(),
            'menunggu' => $allPayments->where('status_verifikasi', StatusPembayaran::Menunggu)->count(),
            'terverifikasi' => $allPayments->where('status_verifikasi', StatusPembayaran::Terverifikasi)->count(),
            'ditolak' => $allPayments->where('status_verifikasi', StatusPembayaran::Ditolak)->count(),
            'total_rupiah' => $allPayments->where('status_verifikasi', StatusPembayaran::Terverifikasi)->sum('jumlah'),
        ];

        return view('admin.pembayaran.index', compact('payments', 'filters', 'stats'));
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load(['booking.wisatawan', 'booking.kamar.homestay.pemilik', 'booking.paket']);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verify(Pembayaran $pembayaran): RedirectResponse
    {
        $this->authorize('verify', $pembayaran);

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update([
                'status_verifikasi' => StatusPembayaran::Terverifikasi->value,
                'catatan_penolakan' => null,
            ]);

            $booking = $pembayaran->booking()->lockForUpdate()->firstOrFail();

            if (in_array($booking->status, [StatusBooking::MenungguVerifikasi, StatusBooking::MenungguPembayaran], true)) {
                $booking->update([
                    'status' => StatusBooking::Dikonfirmasi->value,
                    'catatan_penolakan' => null,
                ]);
            }
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran)
            ->with('success', 'Pembayaran terverifikasi. Reservasi otomatis Dikonfirmasi dan E-Tiket wisatawan langsung aktif.');
    }

    public function reject(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $this->authorize('reject', $pembayaran);

        $validated = $request->validate([
            'catatan_penolakan' => ['nullable', 'string', 'max:500'],
        ], [
            'catatan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $reason = isset($validated['catatan_penolakan']) && trim($validated['catatan_penolakan']) !== ''
            ? trim($validated['catatan_penolakan'])
            : 'Bukti pembayaran belum valid atau nominal transfer tidak sesuai. Silakan unggah ulang bukti yang jelas.';

        DB::transaction(function () use ($pembayaran, $reason) {
            $pembayaran->update([
                'status_verifikasi' => StatusPembayaran::Ditolak->value,
                'catatan_penolakan' => $reason,
            ]);

            $booking = $pembayaran->booking()->lockForUpdate()->firstOrFail();

            if ($booking->status === StatusBooking::MenungguVerifikasi) {
                $booking->update([
                    'status' => StatusBooking::MenungguPembayaran->value,
                    'batas_bayar_at' => now()->addHours(12),
                    'catatan_penolakan' => $reason,
                ]);
            }
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran)
            ->with('success', 'Pembayaran ditolak. Pesanan dikembalikan ke status menunggu pembayaran dengan alasan penolakan untuk wisatawan.');
    }
}
