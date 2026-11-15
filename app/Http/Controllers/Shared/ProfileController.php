<?php

namespace App\Http\Controllers\Shared;

use App\Enums\StatusBooking;
use App\Enums\StatusPembayaran;
use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Homestay;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load(['wisatawan', 'pemilikHomestay']);
        $tab = $request->query('tab', 'pengaturan');
        if (! in_array($tab, ['pengaturan', 'aktivitas', 'keamanan', 'info'], true)) {
            $tab = 'pengaturan';
        }

        $activity = $this->buildActivitySummary($user);

        return view('shared.profile', compact('user', 'tab', 'activity'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user()->load(['wisatawan', 'pemilikHomestay']);
        $role = $user->role->value;

        $rules = [
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id_user, 'id_user')],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];

        if ($role === 'wisatawan') {
            $rules['nama_lengkap'] = ['required', 'string', 'max:100'];
            $rules['no_hp'] = ['required', 'string', 'max:20'];
            $rules['asal_kota'] = ['required', 'string', 'max:100'];
        } elseif ($role === 'pemilik') {
            $rules['nama_lengkap'] = ['required', 'string', 'max:100'];
            $rules['no_hp'] = ['required', 'string', 'max:20'];
            $rules['alamat'] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username ini sudah digunakan pengguna lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada akun lain.',
            'foto_profil.image' => 'Foto profil harus berupa file gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'asal_kota.required' => 'Asal kota wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $newAvatarPath = null;
        if ($request->hasFile('foto_profil')) {
            $newAvatarPath = $request->file('foto_profil')->store('avatars', 'public');
        }

        $oldAvatar = $user->foto_profil;

        DB::transaction(function () use ($user, $validated, $role, $newAvatarPath, $request) {
            $userPayload = [
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
            ];

            if ($newAvatarPath !== null) {
                $userPayload['foto_profil'] = $newAvatarPath;
            } elseif ($request->boolean('hapus_foto')) {
                $userPayload['foto_profil'] = null;
            }

            $user->update($userPayload);

            if ($role === 'wisatawan' && $user->wisatawan) {
                $user->wisatawan->update([
                    'nama_wisatawan' => trim($validated['nama_lengkap']),
                    'no_hp' => trim($validated['no_hp']),
                    'asal_kota' => trim($validated['asal_kota']),
                ]);
            } elseif ($role === 'pemilik' && $user->pemilikHomestay) {
                $user->pemilikHomestay->update([
                    'nama_pemilik' => trim($validated['nama_lengkap']),
                    'no_hp' => trim($validated['no_hp']),
                    'alamat' => trim($validated['alamat']),
                ]);
            }
        });

        if ($oldAvatar && ($newAvatarPath !== null || $request->boolean('hapus_foto')) && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('profil.show', ['tab' => 'pengaturan'])
            ->with('success', 'Profil & foto akun Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini terlebih dahulu.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('profil.show', ['tab' => 'keamanan'])
            ->with('success', 'Kata sandi akun berhasil diperbarui. Jaga kerahasiaan kata sandi Anda.');
    }

    public function avatar(User $user): StreamedResponse
    {
        abort_unless($user->foto_profil && Storage::disk('public')->exists($user->foto_profil), 404);

        return Storage::disk('public')->response($user->foto_profil, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function buildActivitySummary(User $user): array
    {
        $role = $user->role->value;

        if ($role === 'wisatawan' && $user->wisatawan) {
            $bookings = Booking::query()
                ->where('id_wisatawan', $user->wisatawan->id_wisatawan)
                ->with(['kamar.homestay'])
                ->orderByDesc('id_booking')
                ->limit(5)
                ->get();

            return [
                'total_booking' => Booking::where('id_wisatawan', $user->wisatawan->id_wisatawan)->count(),
                'aktif_booking' => Booking::where('id_wisatawan', $user->wisatawan->id_wisatawan)
                    ->whereIn('status', [StatusBooking::MenungguPembayaran->value, StatusBooking::MenungguVerifikasi->value, StatusBooking::Dikonfirmasi->value])
                    ->count(),
                'selesai_booking' => Booking::where('id_wisatawan', $user->wisatawan->id_wisatawan)
                    ->where('status', StatusBooking::Selesai->value)
                    ->count(),
                'recent_bookings' => $bookings,
            ];
        }

        if ($role === 'pemilik' && $user->pemilikHomestay) {
            $pemilikId = $user->pemilikHomestay->id_pemilik;
            $bookings = Booking::query()
                ->whereHas('kamar.homestay', fn ($q) => $q->where('id_pemilik', $pemilikId))
                ->with(['wisatawan', 'kamar.homestay'])
                ->orderByDesc('id_booking')
                ->limit(5)
                ->get();

            return [
                'total_homestay' => Homestay::where('id_pemilik', $pemilikId)->count(),
                'total_booking' => Booking::whereHas('kamar.homestay', fn ($q) => $q->where('id_pemilik', $pemilikId))->count(),
                'booking_dikonfirmasi' => Booking::whereHas('kamar.homestay', fn ($q) => $q->where('id_pemilik', $pemilikId))
                    ->where('status', StatusBooking::Dikonfirmasi->value)
                    ->count(),
                'recent_bookings' => $bookings,
            ];
        }

        return [
            'homestay_pending' => Homestay::where('status_verifikasi', StatusVerifikasi::Menunggu->value)->count(),
            'pembayaran_pending' => Pembayaran::where('status_verifikasi', StatusPembayaran::Menunggu->value)->count(),
            'total_users' => User::count(),
            'recent_bookings' => collect(),
        ];
    }
}
