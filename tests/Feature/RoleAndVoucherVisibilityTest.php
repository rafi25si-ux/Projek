<?php

namespace Tests\Feature;

use App\Models\Promo;
use App\Models\Reservasi;
use App\Models\Studio;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAndVoucherVisibilityTest extends TestCase
{
    use RefreshDatabase;

    private function createStudio(): Studio
    {
        return Studio::create([
            'nama' => 'Studio A - Reguler',
            'deskripsi' => 'Studio latihan band',
            'kapasitas' => 6,
            'harga_per_jam' => 50000,
        ]);
    }

    public function test_public_home_does_not_display_active_voucher_codes(): void
    {
        $this->createStudio();
        Promo::create([
            'kode' => 'RAHASIA50',
            'tipe_potongan' => 'persen',
            'potongan' => 50,
            'berlaku_mulai' => now()->subDay()->toDateString(),
            'berlaku_sampai' => now()->addDays(7)->toDateString(),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('RAHASIA50');
        $response->assertDontSee('Promo Spesial Aktif');
    }

    public function test_admin_is_redirected_directly_to_admin_panel_from_public_and_customer_routes(): void
    {
        $studio = $this->createStudio();
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('home'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('katalog'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('studio.detail', $studio))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('riwayat'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_panel_has_no_customer_website_link_and_pelanggan_cannot_access_admin(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin2@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Pelanggan Test',
            'email' => 'user@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08987654321',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $adminDashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminDashboard->assertOk();
        $adminDashboard->assertDontSee('Lihat Website');

        $this->actingAs($pelanggan)->get(route('admin.dashboard'))->assertRedirect(route('home'));
    }

    public function test_admin_login_and_logout_redirect_appropriately(): void
    {
        User::create([
            'name' => 'Admin Auth',
            'email' => 'adminauth@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->post('/login', [
            'email' => 'adminauth@test.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_pelanggan_booking_page_hides_voucher_input_and_discount_row_by_default(): void
    {
        $studio = $this->createStudio();
        $pelanggan = User::create([
            'name' => 'Pelanggan Booking',
            'email' => 'booking@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08987654321',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($pelanggan)->get(route('booking.create', $studio));

        $response->assertOk();
        $response->assertDontSee('SOBATPOSITIF');
        $response->assertSee('id="voucherCollapse"', false);
        $response->assertSee('summary-line d-none" id="summaryDiskonRow"', false);
    }

    public function test_all_admin_and_pelanggan_pages_render_without_errors(): void
    {
        $studio = $this->createStudio();

        $admin = User::create([
            'name' => 'Admin Render',
            'email' => 'adminrender@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Pelanggan Render',
            'email' => 'pelangganrender@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08987654321',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        // Guest / auth pages
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();

        // Pelanggan pages
        $this->actingAs($pelanggan)->get(route('home'))->assertOk();
        $this->actingAs($pelanggan)->get(route('katalog'))->assertOk();
        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))->assertOk();
        $this->actingAs($pelanggan)->get(route('booking.create', $studio))->assertOk();
        $this->actingAs($pelanggan)->get(route('riwayat'))->assertOk();
        $this->actingAs($pelanggan)->get(route('favorit.index'))->assertOk();
        $this->actingAs($pelanggan)->get(route('ulasan.index'))->assertOk()->assertSee('Ulasan & Rating');

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.edit', $studio))->assertOk();
        $this->actingAs($admin)->get(route('admin.fasilitas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.promo.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pembayaran.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.ulasan.index'))->assertOk();
    }

    public function test_pelanggan_can_submit_review_and_rating_and_it_integrates_into_admin_panel(): void
    {
        $studio = $this->createStudio();

        $admin = User::create([
            'name' => 'Admin Review',
            'email' => 'adminreview@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Budi Musisi',
            'email' => 'budi@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08987654321',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $reservasi = Reservasi::create([
            'kode' => 'SMP-20261202-TEST',
            'kode_booking' => 'SMP-20261202-TEST',
            'user_id' => $pelanggan->id,
            'studio_id' => $studio->id,
            'tanggal' => now()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'durasi_jam' => 2,
            'subtotal' => 100000,
            'diskon' => 0,
            'total_harga' => 100000,
            'total_bayar' => 100000,
            'status' => 'Menunggu pembayaran',
        ]);

        // Cannot submit review while waiting for payment
        $this->actingAs($pelanggan)
            ->post(route('ulasan.store', $reservasi), [
                'rating' => 5,
                'komentar' => 'Belum dibayar',
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('ulasans', 0);

        // Admin confirms reservation (Dikonfirmasi)
        $this->actingAs($admin)
            ->patch(route('admin.reservasi.status', $reservasi), ['status' => 'Dikonfirmasi'])
            ->assertSessionHas('success');

        // Pelanggan sees review CTA in riwayat, dedicated ulasan menu/page, and review form in studio detail & riwayat detail
        $this->actingAs($pelanggan)->get(route('riwayat'))->assertSee('Beri Ulasan');
        $this->actingAs($pelanggan)->get(route('ulasan.index'))
            ->assertOk()
            ->assertSee('Ulasan & Rating')
            ->assertSee('SMP-20261202-TEST')
            ->assertSee('Pilih Rating Bintang');
        $this->actingAs($pelanggan)->get(route('riwayat.detail', $reservasi))->assertSee('Pilih Rating Bintang');
        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))->assertSee('Tambah Ulasan & Rating Anda', false);

        // Pelanggan submits rating & review
        $this->actingAs($pelanggan)
            ->post(route('ulasan.store', $reservasi), [
                'rating' => 5,
                'komentar' => 'Akustik studio mantap dan peralatan sangat terawat!',
            ])
            ->assertSessionHas('success');

        $ulasan = Ulasan::first();
        $this->assertNotNull($ulasan);
        $this->assertSame(5, (int) $ulasan->rating);

        // Duplicate review prevented
        $this->actingAs($pelanggan)
            ->post(route('ulasan.store', $reservasi), [
                'rating' => 4,
                'komentar' => 'Ulasan ganda',
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('ulasans', 1);

        // Visible in customer studio detail & admin views
        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))
            ->assertSee('Akustik studio mantap dan peralatan sangat terawat!');

        $this->actingAs($admin)->get(route('admin.ulasan.index', ['studio_id' => $studio->id, 'rating' => 5]))
            ->assertOk()
            ->assertSee('Budi Musisi')
            ->assertSee('SMP-20261202-TEST')
            ->assertSee('Akustik studio mantap dan peralatan sangat terawat!');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Akustik studio mantap dan peralatan sangat terawat!');

        $this->actingAs($admin)->get(route('admin.studio.index'))
            ->assertOk()
            ->assertSee('5.0');

        $this->actingAs($admin)->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee('5/5 Diulas');

        // Admin can delete review
        $this->actingAs($admin)
            ->delete(route('admin.ulasan.destroy', $ulasan))
            ->assertSessionHas('success');
        $this->assertDatabaseCount('ulasans', 0);
    }
}
