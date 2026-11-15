<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    use HasFactory;

    protected $table = 'paket_wisata';

    protected $primaryKey = 'id_paket';

    public $timestamps = false;

    protected $fillable = [
        'id_homestay',
        'nama_paket',
        'deskripsi',
        'harga',
        'durasi',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id_paket';
    }

    public function homestay()
    {
        return $this->belongsTo(Homestay::class, 'id_homestay', 'id_homestay');
    }

    public function bookingPaket()
    {
        return $this->hasMany(BookingPaket::class, 'id_paket', 'id_paket');
    }

    /**
     * Resolve a curated Indonesian village-tourism photo matching the package theme.
     */
    public function coverPhoto(): string
    {
        $title = mb_strtolower($this->nama_paket.' '.$this->deskripsi);

        return match (true) {
            str_contains($title, 'memasak') || str_contains($title, 'kuliner') || str_contains($title, 'masak') => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=900&q=80',
            str_contains($title, 'tenun') || str_contains($title, 'batik') || str_contains($title, 'kerajinan') || str_contains($title, 'adat') => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=80',
            str_contains($title, 'curug') || str_contains($title, 'air terjun') || str_contains($title, 'hutan') || str_contains($title, 'pinus') => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80',
            str_contains($title, 'bambu') || str_contains($title, 'jamu') || str_contains($title, 'herbal') || str_contains($title, 'subak') => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=80',
            str_contains($title, 'sawah') || str_contains($title, 'tani') || str_contains($title, 'kopi') || str_contains($title, 'kebun') => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=80',
            default => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
        };
    }
}
