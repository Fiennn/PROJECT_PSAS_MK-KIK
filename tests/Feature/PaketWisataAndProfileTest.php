<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Homestay;
use App\Models\Kamar;
use App\Models\PaketWisata;
use App\Models\PemilikHomestay;
use App\Models\User;
use App\Models\Wisatawan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaketWisataAndProfileTest extends TestCase
{
    use RefreshDatabase;

    private function createWisatawanUser(): User
    {
        $user = User::factory()->wisatawan()->create();
        Wisatawan::factory()->create(['id_user' => $user->id_user, 'nama_wisatawan' => 'Ayu Lestari']);

        return $user;
    }

    private function createPemilikUser(): array
    {
        $user = User::factory()->pemilik()->create();
        $pemilik = PemilikHomestay::factory()->create(['id_user' => $user->id_user, 'nama_pemilik' => 'Wayan Sutarja']);

        return [$user, $pemilik];
    }

    public function test_public_paket_wisata_catalog_shows_only_approved_homestay_packages_and_filters(): void
    {
        $approved = Homestay::factory()->create(['nama_homestay' => 'Homestay Baturraden Asri']);
        Kamar::factory()->create(['id_homestay' => $approved->id_homestay]);
        PaketWisata::factory()->create([
            'id_homestay' => $approved->id_homestay,
            'nama_paket' => 'Susur Curug Limpakuwus',
            'durasi' => '3 jam',
            'harga' => 65000,
        ]);

        $pending = Homestay::factory()->menunggu()->create(['nama_homestay' => 'Homestay Menunggu']);
        PaketWisata::factory()->create([
            'id_homestay' => $pending->id_homestay,
            'nama_paket' => 'Paket Rahasia Pending',
            'durasi' => '2 jam',
        ]);

        $this->get(route('paket.index'))
            ->assertOk()
            ->assertSee('Susur Curug Limpakuwus')
            ->assertDontSee('Paket Rahasia Pending');

        $this->get(route('paket.index', ['q' => 'Curug', 'durasi' => '3 jam']))
            ->assertOk()
            ->assertSee('Susur Curug Limpakuwus');

        $this->get(route('paket.index', ['tema' => 'alam']))
            ->assertOk()
            ->assertSee('Susur Curug Limpakuwus');
    }

    public function test_public_paket_detail_renders_and_links_preselected_booking_url(): void
    {
        $homestay = Homestay::factory()->create(['nama_homestay' => 'Homestay Penglipuran']);
        $room = Kamar::factory()->create(['id_homestay' => $homestay->id_homestay, 'nama_kamar' => 'Kamar Melati']);
        $paket = PaketWisata::factory()->create([
            'id_homestay' => $homestay->id_homestay,
            'nama_paket' => 'Kelas Memasak Desa',
        ]);

        $this->get(route('paket.show', $paket))
            ->assertOk()
            ->assertSee('Kelas Memasak Desa')
            ->assertSee('Kamar Melati')
            ->assertSee(route('wisatawan.booking.create', [$room, 'paket' => $paket->id_paket]), false);

        $pending = Homestay::factory()->menunggu()->create();
        $hiddenPaket = PaketWisata::factory()->create(['id_homestay' => $pending->id_homestay]);

        $this->get(route('paket.show', $hiddenPaket))->assertNotFound();
    }

    public function test_wisatawan_booking_form_preselects_paket_from_query_string(): void
    {
        $user = $this->createWisatawanUser();
        $homestay = Homestay::factory()->create();
        $room = Kamar::factory()->create(['id_homestay' => $homestay->id_homestay]);
        $paket = PaketWisata::factory()->create([
            'id_homestay' => $homestay->id_homestay,
            'nama_paket' => 'Tur Hutan Pinus',
        ]);

        $this->actingAs($user)
            ->get(route('wisatawan.booking.create', [$room, 'paket' => $paket->id_paket]))
            ->assertOk()
            ->assertSee('Tur Hutan Pinus')
            ->assertSee('value="1"', false);
    }

    public function test_navbar_hides_dashboard_text_and_renders_user_profile_dropdown_with_logout_confirmation(): void
    {
        $user = $this->createWisatawanUser();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Ayu Lestari')
            ->assertSee('Keluar dari Akun?')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('profil.show'), false)
            ->assertDontSee('>Dashboard<', false);

        $this->get(route('paket.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertDontSee('>Keunggulan<', false);
    }

    public function test_authenticated_user_can_view_and_update_profile_and_upload_avatar(): void
    {
        Storage::fake('public');
        $user = $this->createWisatawanUser();

        $this->get(route('profil.show'))->assertRedirect(route('login'));

        foreach (['pengaturan', 'aktivitas', 'keamanan', 'info'] as $tab) {
            $this->actingAs($user)
                ->get(route('profil.show', ['tab' => $tab]))
                ->assertOk();
        }

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('avatar.png', $tinyPng);

        $this->actingAs($user)
            ->patch(route('profil.update'), [
                'username' => 'ayu_baru',
                'email' => 'ayu.baru@example.com',
                'nama_lengkap' => 'Ayu Lestari Putri',
                'no_hp' => '081234567899',
                'asal_kota' => 'Purwokerto',
                'foto_profil' => $file,
            ])
            ->assertRedirect(route('profil.show', ['tab' => 'pengaturan']))
            ->assertSessionHas('success');

        $freshUser = $user->fresh('wisatawan');
        $this->assertSame('ayu_baru', $freshUser->username);
        $this->assertSame('Ayu Lestari Putri', $freshUser->wisatawan->nama_wisatawan);
        $this->assertNotNull($freshUser->foto_profil);
        Storage::disk('public')->assertExists($freshUser->foto_profil);

        $this->actingAs($freshUser)
            ->get(route('profil.avatar', $freshUser))
            ->assertOk();

        $oldPath = $freshUser->foto_profil;
        $this->actingAs($freshUser)
            ->patch(route('profil.update'), [
                'username' => 'ayu_baru',
                'email' => 'ayu.baru@example.com',
                'nama_lengkap' => 'Ayu Lestari Putri',
                'no_hp' => '081234567899',
                'asal_kota' => 'Purwokerto',
                'hapus_foto' => '1',
            ])
            ->assertRedirect(route('profil.show', ['tab' => 'pengaturan']));

        $this->assertNull($freshUser->fresh()->foto_profil);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_authenticated_user_can_update_password_with_valid_current_password(): void
    {
        [$user] = $this->createPemilikUser();
        $user->update(['password' => 'SecretLama123']);

        $this->actingAs($user)
            ->patch(route('profil.password'), [
                'current_password' => 'SalahPassword',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->patch(route('profil.password'), [
                'current_password' => 'SecretLama123',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertRedirect(route('profil.show', ['tab' => 'keamanan']))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('PasswordBaru123', $user->fresh()->password));
    }

    public function test_catalog_hides_facilities_fieldset_when_empty_and_seed_if_empty_populates_fresh_database(): void
    {
        $this->get(route('homestay.index'))
            ->assertOk()
            ->assertDontSee('Fasilitas Diinginkan');

        Storage::fake('local');

        $this->artisan('app:seed-if-empty')->assertSuccessful();

        $this->assertGreaterThan(0, Homestay::disetujui()->count());
        $this->assertGreaterThan(0, \App\Models\ArShelter::where('is_aktif', true)->count());

        $this->get(route('homestay.index'))
            ->assertOk()
            ->assertSee('Fasilitas Diinginkan');
    }
}
