<?php

namespace App\Http\Controllers\Pemilik;

use App\Enums\StatusBooking;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Homestay;
use App\Services\BookingService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, BookingService $bookingService): View
    {
        $bookingService->expireOverdueBookings();

        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();
        $ownerHomestays = Homestay::where('id_pemilik', $pemilik->id_pemilik)->orderBy('nama_homestay')->get();
        $homestayIds = $ownerHomestays->pluck('id_homestay');

        $status = $request->query('status');
        $q = $request->query('q');
        $homestayFilter = $request->query('homestay');
        $allowedStatuses = array_column(StatusBooking::cases(), 'value');

        $bookings = Booking::query()
            ->whereHas('kamar', fn ($query) => $query->whereIn('id_homestay', $homestayIds))
            ->when(
                $status && in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('booking.status', $status)
            )
            ->when($homestayFilter, function ($query, $hId) {
                $query->whereHas('kamar', fn ($k) => $k->where('id_homestay', $hId));
            })
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('booking.id_booking', 'like', "%{$q}%")
                        ->orWhereHas('wisatawan', fn ($w) => $w->where('nama_wisatawan', 'like', "%{$q}%")->orWhere('no_hp', 'like', "%{$q}%"))
                        ->orWhereHas('kamar', fn ($k) => $k->where('nama_kamar', 'like', "%{$q}%"));
                });
            })
            ->with(['kamar.homestay', 'wisatawan.user', 'pembayaran', 'paket'])
            ->orderByDesc('id_booking')
            ->paginate(10)
            ->withQueryString();

        $allBookings = Booking::whereHas('kamar', fn ($query) => $query->whereIn('id_homestay', $homestayIds))->get();
        $counts = [
            'total' => $allBookings->count(),
            'perlu_konfirmasi' => $allBookings->where('status', StatusBooking::MenungguVerifikasi)->count(),
            'dikonfirmasi' => $allBookings->where('status', StatusBooking::Dikonfirmasi)->count(),
            'selesai' => $allBookings->where('status', StatusBooking::Selesai)->count(),
        ];

        return view('pemilik.booking.index', compact(
            'bookings',
            'status',
            'q',
            'homestayFilter',
            'counts',
            'ownerHomestays'
        ));
    }

    public function validateTicket(Request $request, TicketService $ticketService): RedirectResponse
    {
        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();
        $input = (string) $request->input('kode_tiket', '');

        return $this->resolveTicketRedirect($pemilik->id_pemilik, $input, $ticketService);
    }

    public function scan(Request $request, string $code, TicketService $ticketService): RedirectResponse
    {
        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();

        return $this->resolveTicketRedirect($pemilik->id_pemilik, $code, $ticketService);
    }

    private function resolveTicketRedirect(int $pemilikId, string $input, TicketService $ticketService): RedirectResponse
    {
        $bookingId = $ticketService->parseCode($input);

        if (! $bookingId) {
            return back()->with('error', 'Format kode e-tiket tidak valid. Contoh format: HSG-00012 atau masukkan nomor booking.');
        }

        $booking = Booking::query()
            ->where('id_booking', $bookingId)
            ->whereHas('kamar.homestay', fn ($h) => $h->where('id_pemilik', $pemilikId))
            ->with(['wisatawan.user', 'kamar.homestay', 'pembayaran'])
            ->first();

        if (! $booking) {
            return back()->with('error', 'E-Tiket #'.$input.' tidak ditemukan untuk homestay milik Anda. Pastikan tamu memesan pada penginapan Anda.');
        }

        if ($booking->status === StatusBooking::Dibatalkan || $booking->status === StatusBooking::Ditolak) {
            return back()->with('error', 'E-Tiket #'.kode_tiket($booking->id_booking).' tidak berlaku (Status pesanan: '.status_label($booking->status->value).').');
        }

        return redirect()
            ->route('pemilik.booking.show', $booking)
            ->with('success', 'E-Tiket VALID! Tamu: '.($booking->wisatawan->nama_wisatawan ?? 'Wisatawan').' (Kamar '.$booking->kamar->nama_kamar.'). Status pesanan: '.status_label($booking->status->value).'.');
    }

    public function show(Booking $booking, BookingService $bookingService): View
    {
        $bookingService->expireOverdueBookings($booking->id_kamar);
        $booking->refresh();

        $this->authorize('view', $booking);

        $booking->load([
            'kamar.homestay.pemilik',
            'wisatawan.user',
            'paket',
            'pembayaran' => fn ($query) => $query->orderByDesc('id_pembayaran'),
            'ulasan',
        ]);

        return view('pemilik.booking.show', compact('booking'));
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        $this->authorize('confirm', $booking);

        $booking->update([
            'status' => StatusBooking::Dikonfirmasi->value,
            'catatan_penolakan' => null,
        ]);

        return redirect()
            ->route('pemilik.booking.show', $booking)
            ->with('success', 'Pesanan #'.$booking->id_booking.' berhasil dikonfirmasi. Kamar siap menyambut tamu pada tanggal check-in.');
    }

    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('view', $booking);
        $pemilik = $request->user()->pemilikHomestay()->firstOrFail();

        abort_unless((int) $booking->kamar->homestay->id_pemilik === (int) $pemilik->id_pemilik, 403);

        if ($booking->status !== StatusBooking::Dikonfirmasi) {
            return back()->with('error', 'Check-in tamu hanya dapat dilakukan pada pesanan berstatus Dikonfirmasi.');
        }

        if ($booking->checked_in_at !== null) {
            return back()->with('success', 'Tamu untuk reservasi #'.$booking->id_booking.' sudah tercatat check-in.');
        }

        $booking->update(['checked_in_at' => now()]);

        return redirect()
            ->route('pemilik.booking.show', $booking)
            ->with('success', 'Tamu berhasil dicatat Check-In pada '.now()->format('d M Y, H:i').' WIB. Selamat menyambut wisatawan!');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('reject', $booking);

        $validated = $request->validate([
            'catatan_penolakan' => ['nullable', 'string', 'max:500'],
        ], [
            'catatan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $reason = isset($validated['catatan_penolakan']) && trim($validated['catatan_penolakan']) !== ''
            ? trim($validated['catatan_penolakan'])
            : 'Pesanan ditolak oleh pengelola homestay.';

        $booking->update([
            'status' => StatusBooking::Ditolak->value,
            'catatan_penolakan' => $reason,
        ]);

        return redirect()
            ->route('pemilik.booking.show', $booking)
            ->with('success', 'Pesanan #'.$booking->id_booking.' ditolak. Kamar kembali tersedia untuk wisatawan lain.');
    }

    public function complete(Booking $booking): RedirectResponse
    {
        $this->authorize('complete', $booking);

        $booking->update(['status' => StatusBooking::Selesai->value]);

        return redirect()
            ->route('pemilik.booking.show', $booking)
            ->with('success', 'Pesanan #'.$booking->id_booking.' ditandai selesai. Terima kasih telah menyambut tamu dengan keramahan desa.');
    }
}
