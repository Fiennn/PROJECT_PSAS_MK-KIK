<?php

namespace App\Models;

use App\Enums\StatusVerifikasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homestay extends Model
{
    use HasFactory;

    protected $table = 'homestay';

    protected $primaryKey = 'id_homestay';

    public $timestamps = false;

    protected $fillable = [
        'id_pemilik',
        'nama_homestay',
        'deskripsi',
        'alamat',
        'latitude',
        'longitude',
        'nama_bank',
        'nomor_rekening',
        'atas_nama_rekening',
        'nomor_ewallet',
        'status_verifikasi',
    ];

    public function hasCustomPayoutAccount(): bool
    {
        return filled($this->nomor_rekening) || filled($this->nomor_ewallet);
    }

    /**
     * Resolve curated village homestay cover photo for cards and reservation thumbnails.
     */
    public function coverPhotoUrl(): string
    {
        $curatedPhotos = [
            'Homestay Rumah Kayu' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
            'Homestay Rumah Kayu Asri' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
            'Griya Sawah Hijau' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
            'Joglo Lembah Serayu' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
            'Omah Jati' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
            'Omah Jati Penglipuran' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
            'Rumah Bambu Lestari' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=800&q=80',
            'Homestay Baturraden Asri' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80',
            'Homestay Bukit Menoreh' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=800&q=80',
            'Pondok Kopi Priangan' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80',
        ];

        $fallbackPhotos = [
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=800&q=80',
        ];

        return $curatedPhotos[$this->nama_homestay]
            ?? $fallbackPhotos[((int) $this->id_homestay) % count($fallbackPhotos)];
    }

    protected function casts(): array
    {
        return [
            'status_verifikasi' => StatusVerifikasi::class,
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id_homestay';
    }

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status_verifikasi', StatusVerifikasi::Disetujui->value);
    }

    /**
     * Add average rating and review count from reviews on this homestay's bookings.
     */
    public function scopeWithRatingStats(Builder $query): Builder
    {
        $base = fn () => Ulasan::query()
            ->join('booking', 'booking.id_booking', '=', 'ulasan.id_booking')
            ->join('kamar', 'kamar.id_kamar', '=', 'booking.id_kamar')
            ->whereColumn('kamar.id_homestay', 'homestay.id_homestay');

        return $query->addSelect([
            'ulasan_avg_rating' => $base()->selectRaw('round(avg(ulasan.rating), 1)'),
            'ulasan_count' => $base()->selectRaw('count(ulasan.id_ulasan)'),
        ]);
    }

    public function pemilik()
    {
        return $this->belongsTo(PemilikHomestay::class, 'id_pemilik', 'id_pemilik');
    }

    public function arShelter()
    {
        return $this->hasOne(ArShelter::class, 'id_homestay', 'id_homestay');
    }

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_homestay', 'id_homestay');
    }

    public function paket()
    {
        return $this->hasMany(PaketWisata::class, 'id_homestay', 'id_homestay');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'homestay_fasilitas',
            'id_homestay',
            'id_fasilitas'
        )->withPivot('id_homestay_fasilitas');
    }

    public function booking()
    {
        return $this->hasManyThrough(
            Booking::class,
            Kamar::class,
            'id_homestay',
            'id_kamar',
            'id_homestay',
            'id_kamar'
        );
    }
}
