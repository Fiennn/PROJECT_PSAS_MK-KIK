<?php

namespace Tests\Feature;

use App\Enums\StatusKamar;
use App\Enums\StatusVerifikasi;
use App\Models\ArShelter;
use App\Models\Fasilitas;
use App\Models\Homestay;
use App\Models\Kamar;
use App\Models\PemilikHomestay;
use App\Models\User;
use Database\Seeders\ArShelterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RadarFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createApprovedGeolocatedHomestay(array $homestayOverrides = []): Homestay
    {
        $ownerUser = User::factory()->pemilik()->create();
        $pemilik = PemilikHomestay::factory()->create(['id_user' => $ownerUser->id_user]);

        $homestay = Homestay::factory()->create(array_merge([
            'id_pemilik' => $pemilik->id_pemilik,
            'nama_homestay' => 'Homestay Baturraden Asri',
            'alamat' => 'Jl. Raya Baturraden KM 7, Karangsalam',
            'latitude' => -7.3264500,
            'longitude' => 109.2298500,
            'status_verifikasi' => StatusVerifikasi::Disetujui->value,
        ], $homestayOverrides));

        Kamar::factory()->create([
            'id_homestay' => $homestay->id_homestay,
            'nama_kamar' => 'Kamar Pinus Deluxe',
            'harga_per_malam' => 275000,
            'status' => StatusKamar::Tersedia->value,
        ]);

        return $homestay;
    }

    public function test_radar_page_renders_and_supports_deep_link_target(): void
    {
        $this->seed(ArShelterSeeder::class);

        $firstShelter = ArShelter::aktif()->firstOrFail();

        $this->get(route('radar.index'))
            ->assertOk()
            ->assertSee('Radar AR Banyumas')
            ->assertSee('Pos Pokdarwis');

        $this->get(route('radar.index', ['target' => $firstShelter->id_shelter]))
            ->assertOk()
            ->assertViewHas('initialTargetId', $firstShelter->id_shelter);
    }

    public function test_radar_api_validates_coordinates_and_calculates_distance_and_filters(): void
    {
        $homestay = $this->createApprovedGeolocatedHomestay();

        $linked = ArShelter::create([
            'id_homestay' => $homestay->id_homestay,
            'kode_shelter' => 'SHL-901',
            'nama' => $homestay->nama_homestay,
            'kategori' => 'Homestay',
            'tipe_shelter' => 'penginapan',
            'kecamatan' => 'BATURRADEN',
            'desa' => 'KARANGSALAM',
            'alamat' => $homestay->alamat,
            'latitude' => -7.3264500,
            'longitude' => 109.2298500,
            'is_mitra_pokdarwis' => true,
            'is_aktif' => true,
        ]);

        ArShelter::create([
            'kode_shelter' => 'POS-901',
            'nama' => 'Pos Pokdarwis Gerbang Baturraden',
            'kategori' => 'Pos Pokdarwis & Wisata',
            'tipe_shelter' => 'pos_wisata',
            'kecamatan' => 'BATURRADEN',
            'desa' => 'KARANGMANGU',
            'alamat' => 'Lokawisata Baturraden',
            'latitude' => -7.3119500,
            'longitude' => 109.2294000,
            'is_mitra_pokdarwis' => true,
            'is_aktif' => true,
        ]);

        ArShelter::create([
            'kode_shelter' => 'SHL-OFF',
            'nama' => 'Shelter Nonaktif Rahasia',
            'kategori' => 'Villa',
            'tipe_shelter' => 'penginapan',
            'kecamatan' => 'BATURRADEN',
            'desa' => 'REMPOAH',
            'alamat' => 'Baturraden',
            'latitude' => -7.3300000,
            'longitude' => 109.2300000,
            'is_aktif' => false,
        ]);

        // Validasi koordinat wajib
        $this->getJson('/api/radar-shelters')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lat', 'lng']);

        // Hanya titik aktif tampil
        $response = $this->getJson('/api/radar-shelters?lat=-7.32645&lng=109.22985')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('stats.total', 2)
            ->assertJsonPath('stats.bookable', 1)
            ->assertJsonPath('stats.landmarks', 1)
            ->assertJsonFragment(['nama' => 'Homestay Baturraden Asri'])
            ->assertJsonMissing(['nama' => 'Shelter Nonaktif Rahasia']);

        $first = $response->json('data.0');
        $this->assertSame($linked->id_shelter, $first['id']);
        $this->assertTrue($first['bisa_booking']);
        $this->assertSame(275000, $first['harga_mulai']);

        // Filter booking_only=1 hanya kembalikan yang terhubung booking
        $this->getJson('/api/radar-shelters?lat=-7.32645&lng=109.22985&booking_only=1')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonMissing(['nama' => 'Pos Pokdarwis Gerbang Baturraden']);

        // Filter kategori Pos Pokdarwis & Wisata
        $this->getJson('/api/radar-shelters?lat=-7.32645&lng=109.22985&kategori=' . urlencode('Pos Pokdarwis & Wisata'))
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonFragment(['nama' => 'Pos Pokdarwis Gerbang Baturraden']);
    }

    public function test_radar_show_endpoint_returns_target_and_rejects_inactive(): void
    {
        $active = ArShelter::create([
            'kode_shelter' => 'POS-101',
            'nama' => 'Pos Wisata Karangsalam',
            'kategori' => 'Pos Pokdarwis & Wisata',
            'tipe_shelter' => 'pos_wisata',
            'kecamatan' => 'BATURRADEN',
            'desa' => 'KARANGSALAM',
            'alamat' => 'Desa Karangsalam',
            'latitude' => -7.3250000,
            'longitude' => 109.2300000,
            'is_aktif' => true,
        ]);

        $inactive = ArShelter::create([
            'kode_shelter' => 'SHL-OFF2',
            'nama' => 'Titik Arsip',
            'kategori' => 'Homestay',
            'tipe_shelter' => 'penginapan',
            'kecamatan' => 'SOKARAJA',
            'desa' => 'SOKARAJA KIDUL',
            'alamat' => 'Sokaraja',
            'latitude' => -7.4500000,
            'longitude' => 109.2900000,
            'is_aktif' => false,
        ]);

        $this->getJson(route('radar.show', $active) . '?lat=-7.32645&lng=109.22985')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $active->id_shelter);

        $this->getJson(route('radar.show', $inactive))
            ->assertNotFound();
    }

    public function test_owner_coordinate_syncs_with_radar_on_admin_verification(): void
    {
        $owner = User::factory()->pemilik()->create();
        PemilikHomestay::factory()->create(['id_user' => $owner->id_user]);
        $admin = User::factory()->admin()->create();
        $wifi = Fasilitas::factory()->create(['nama_fasilitas' => 'WiFi']);

        $this->actingAs($owner)->post(route('pemilik.homestay.store'), [
            'nama_homestay' => 'Pondok Damar Karangsalam',
            'deskripsi' => 'Penginapan nyaman berhawa sejuk di kaki Gunung Slamet dengan taman asri.',
            'alamat' => 'Desa Karangsalam, Baturraden, Banyumas',
            'fasilitas' => [$wifi->id_fasilitas],
            'latitude' => -7.3210000,
            'longitude' => 109.2280000,
            'tampilkan_di_radar' => '1',
            'radar_kategori' => 'Cottage',
            'radar_kecamatan' => 'BATURRADEN',
            'radar_desa' => 'KARANGSALAM',
        ])->assertRedirect(route('pemilik.homestay.index'));

        $homestay = Homestay::where('nama_homestay', 'Pondok Damar Karangsalam')->firstOrFail();
        $shelter = ArShelter::where('id_homestay', $homestay->id_homestay)->firstOrFail();

        // Saat masih menunggu verifikasi, titik radar tersimpan tapi belum aktif publik
        $this->assertFalse($shelter->is_aktif);
        $this->assertSame('Cottage', $shelter->kategori);

        // Setelah Admin menyetujui homestay, titik radar otomatis aktif
        $this->actingAs($admin)->patch(route('admin.homestay.approve', $homestay))->assertRedirect();
        $this->assertTrue($shelter->fresh()->is_aktif);

        // Halaman detail publik homestay menampilkan tombol Pandu Arah via Radar AR
        $this->get(route('homestay.show', $homestay))
            ->assertOk()
            ->assertSee('Pandu Arah via Radar AR');

        // Saat Admin menolak homestay, titik radar kembali nonaktif
        $this->actingAs($admin)->patch(route('admin.homestay.reject', $homestay))->assertRedirect();
        $this->assertFalse($shelter->fresh()->is_aktif);
    }

    public function test_admin_can_crud_radar_shelters_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $pemilik = User::factory()->pemilik()->create();
        $wisatawan = User::factory()->wisatawan()->create();

        // Non-admin ditolak
        $this->actingAs($pemilik)->get(route('admin.radar.index'))->assertForbidden();
        $this->actingAs($wisatawan)->get(route('admin.radar.index'))->assertForbidden();

        // Admin membuka daftar & form create
        $this->actingAs($admin)->get(route('admin.radar.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.radar.create'))->assertOk();

        // Admin membuat Pos Pokdarwis baru
        $this->actingAs($admin)->post(route('admin.radar.store'), [
            'nama' => 'Pos Pokdarwis Limpakuwus',
            'kategori' => 'Pos Pokdarwis & Wisata',
            'kecamatan' => 'SUMBANG',
            'desa' => 'LIMPAKUWUS',
            'alamat' => 'Area Hutan Pinus Limpakuwus',
            'deskripsi' => 'Pusat informasi jalur wisata hutan pinus.',
            'latitude' => -7.3055000,
            'longitude' => 109.2485000,
            'elevasi_mdpl' => 750,
            'is_aktif' => '1',
            'is_mitra_pokdarwis' => '1',
        ])->assertRedirect(route('admin.radar.index'));

        $shelter = ArShelter::where('nama', 'Pos Pokdarwis Limpakuwus')->firstOrFail();
        $this->assertSame('pos_wisata', $shelter->tipe_shelter);
        $this->assertTrue($shelter->is_aktif);

        // Admin edit & update
        $this->actingAs($admin)->get(route('admin.radar.edit', $shelter))->assertOk();
        $this->actingAs($admin)->put(route('admin.radar.update', $shelter), [
            'nama' => 'Pos Pokdarwis Pinus Limpakuwus',
            'kategori' => 'Pos Pokdarwis & Wisata',
            'kecamatan' => 'SUMBANG',
            'desa' => 'LIMPAKUWUS',
            'alamat' => 'Area Hutan Pinus Limpakuwus',
            'latitude' => -7.3055000,
            'longitude' => 109.2485000,
            'is_aktif' => '1',
            'is_mitra_pokdarwis' => '1',
        ])->assertRedirect(route('admin.radar.index'));

        $this->assertDatabaseHas('ar_shelters', [
            'id_shelter' => $shelter->id_shelter,
            'nama' => 'Pos Pokdarwis Pinus Limpakuwus',
        ]);

        // Toggle status
        $this->actingAs($admin)->patch(route('admin.radar.toggle', $shelter))->assertRedirect();
        $this->assertFalse($shelter->fresh()->is_aktif);

        // Destroy
        $this->actingAs($admin)->delete(route('admin.radar.destroy', $shelter))
            ->assertRedirect(route('admin.radar.index'));
        $this->assertDatabaseMissing('ar_shelters', ['id_shelter' => $shelter->id_shelter]);
    }
}
