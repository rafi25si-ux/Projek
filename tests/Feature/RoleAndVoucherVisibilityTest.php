<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Promo;
use App\Models\Reservasi;
use App\Models\Studio;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
        $this->actingAs($pelanggan)->get(route('jadwal.index'))->assertOk();
        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))->assertOk();
        $this->actingAs($pelanggan)->get(route('booking.create', $studio))->assertOk();
        $this->actingAs($pelanggan)->get(route('riwayat'))->assertOk();
        $this->actingAs($pelanggan)->get(route('favorit.index'))->assertOk();
        $this->actingAs($pelanggan)->get(route('ulasan.index'))->assertOk()->assertSee('Ulasan & Rating');
        $this->actingAs($pelanggan)->get(route('profil.edit'))->assertOk();

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.jadwal.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.studio.edit', $studio))->assertOk();
        $this->actingAs($admin)->get(route('admin.fasilitas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.layanan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.promo.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reservasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pembayaran.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.ulasan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.profil.edit'))->assertOk();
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

        // Admin marks reservation Selesai (auto-notifies customer to review)
        $this->actingAs($admin)
            ->patch(route('admin.reservasi.status', $reservasi), ['status' => 'Selesai'])
            ->assertSessionHas('success');

        // Pelanggan sees review CTA in riwayat, dedicated ulasan menu/page, and review form in riwayat detail
        $this->actingAs($pelanggan)->get(route('riwayat'))->assertSee('Beri Ulasan');
        $this->actingAs($pelanggan)->get(route('ulasan.index'))
            ->assertOk()
            ->assertSee('Ulasan & Rating')
            ->assertSee('SMP-20261202-TEST')
            ->assertSee('Pilih Rating Bintang');
        $this->actingAs($pelanggan)->get(route('riwayat.detail', $reservasi))->assertSee('Pilih Rating Bintang');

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

        $this->actingAs($admin)->get(route('admin.ulasan.index'))
            ->assertOk()
            ->assertDontSee('Filter Studio')
            ->assertDontSee('Filter Rating')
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

    public function test_calm_palette_custom_logo_and_full_lifecycle_notifications(): void
    {
        Storage::fake('public');
        $studio = $this->createStudio();

        $admin = User::create([
            'name' => 'Admin Notif',
            'email' => 'adminnotif@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08123456789',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Sari Musisi',
            'email' => 'sari@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08987654321',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        // 1. Clean human-crafted palette & custom SVG logo rendered + white bordered topbar pills of equal height on both customer and admin
        $homeResp = $this->actingAs($pelanggan)->get(route('home'));
        $homeResp->assertOk()
            ->assertSee('brand-emblem')
            ->assertSee('--app-accent: #2a6168', false)
            ->assertSee('background-color: #ffffff; border: 1.5px solid #94a3b8', false)
            ->assertSee('height: 36px', false)
            ->assertSee('Sari Musisi')
            ->assertSee('Pelanggan')
            ->assertDontSee('sidebar-profile-card')
            ->assertDontSee('bi-music-note-beamed')
            ->assertDontSee('#ffc107');

        $adminResp = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminResp->assertOk()
            ->assertSee('brand-emblem')
            ->assertSee('--app-accent: #2a6168', false)
            ->assertSee('background-color: #ffffff; border: 1.5px solid #94a3b8', false)
            ->assertSee('height: 36px', false)
            ->assertSee('Admin Notif')
            ->assertDontSee('bi-music-note-beamed')
            ->assertDontSee('#ffc107');

        // 2. Pelanggan books studio -> receives booking notification
        $besok = now()->addDay()->toDateString();
        $this->actingAs($pelanggan)->post(route('booking.store', $studio), [
            'tanggal' => $besok,
            'jam_mulai' => '13:00',
            'durasi_jam' => 2,
        ])->assertRedirect();

        $reservasi = Reservasi::where('user_id', $pelanggan->id)->firstOrFail();
        $this->assertTrue(
            $pelanggan->unreadNotifications()->where('data->judul', 'Reservasi Berhasil Dibuat')->exists()
        );

        // 3. Pelanggan uploads payment proof -> both pelanggan & admin notified
        $this->actingAs($pelanggan)->post(route('riwayat.upload_bukti', $reservasi), [
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHas('success');

        $this->assertTrue(
            $pelanggan->unreadNotifications()->where('data->judul', 'Bukti Pembayaran Terunggah')->exists()
        );
        $this->assertTrue(
            $admin->unreadNotifications()->where('data->judul', 'Pembayaran Baru Perlu Verifikasi')->exists()
        );

        // 4. Admin rejects then approves payment -> pelanggan receives both notifications
        $pembayaran = Pembayaran::where('reservasi_id', $reservasi->id)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.pembayaran.verifikasi', $pembayaran), [
            'aksi' => 'tolak',
            'alasan_penolakan' => 'Foto buram',
        ])->assertSessionHas('success');

        $this->assertTrue(
            $pelanggan->unreadNotifications()->where('data->judul', 'Pembayaran Ditolak')->exists()
        );

        $this->actingAs($admin)->post(route('admin.pembayaran.verifikasi', $pembayaran), [
            'aksi' => 'terima',
        ])->assertSessionHas('success');

        $notifSukses = $pelanggan->unreadNotifications()->where('data->judul', 'Pembayaran Berhasil & Dikonfirmasi')->first();
        $this->assertNotNull($notifSukses);

        // 5. Pelanggan UI shows payment success notification & clicking marks it read
        $this->actingAs($pelanggan)->get(route('home'))
            ->assertSee('Pembayaran Berhasil &amp; Dikonfirmasi', false);

        $this->actingAs($pelanggan)->get(route('notifikasi.baca', $notifSukses->id))
            ->assertRedirect(route('riwayat.detail', $reservasi));
        $this->assertNotNull($notifSukses->fresh()->read_at);

        // 6. Mark all read works cleanly
        $this->actingAs($pelanggan)->post(route('notifikasi.baca_semua'))->assertRedirect();
        $this->assertSame(0, $pelanggan->unreadNotifications()->count());
    }

    public function test_booking_hour_selection_and_proposal_feature_alignment(): void
    {
        $admin = User::create([
            'name' => 'Admin Proposal',
            'email' => 'admin.proposal@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08111222333',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Budi Gitaris',
            'email' => 'budi@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08555666777',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $fasilitas = Fasilitas::create(['nama' => 'Drum Tama Imperialstar']);
        $studio = $this->createStudio();
        $studio->fasilitas()->attach($fasilitas->id);

        // 1. Katalog / Beranda displays unified search bar (FR-02)
        $this->get(route('katalog', ['q' => 'Studio A']))
            ->assertOk()
            ->assertSee('name="q"', false)
            ->assertSee('Studio A - Reguler');

        // 2. Booking page shows automatic Jam Mulai & Jam Selesai display without dropdowns, balanced grid, 1-click cancel, & accepts jam_selesai (FR-05)
        $besok = now()->addDay()->toDateString();
        $this->actingAs($pelanggan)->get(route('booking.create', $studio))
            ->assertOk()
            ->assertSee('id="displayJamMulai"', false)
            ->assertSee('id="displayJamSelesai"', false)
            ->assertDontSee('<select name="jam_mulai"', false)
            ->assertDontSee('<select name="jam_selesai"', false)
            ->assertSee('clearJamSelection()', false)
            ->assertSee('class="slot-grid"', false);

        $this->actingAs($pelanggan)->post(route('booking.store', $studio), [
            'tanggal' => $besok,
            'jam_mulai' => '14:00',
            'jam_selesai' => '17:00',
        ])->assertRedirect();

        $resBesok = Reservasi::where('user_id', $pelanggan->id)->firstOrFail();
        $this->assertSame(3, (int) $resBesok->durasi_jam);
        $this->assertSame(150000, (int) $resBesok->total_bayar);

        // 3. Riwayat status filter works (FR-09)
        $this->actingAs($pelanggan)->get(route('riwayat', ['status' => 'Dikonfirmasi']))
            ->assertOk()
            ->assertSee('Anda belum memiliki riwayat reservasi studio.');
        $this->actingAs($pelanggan)->get(route('riwayat', ['status' => 'Menunggu pembayaran']))
            ->assertOk()
            ->assertSee($resBesok->kode_booking)
            ->assertDontSee('Anda belum memiliki riwayat reservasi studio.');

        // 4. H-1 cancellation rule (FR-10)
        $resBesok->update(['status' => 'Dikonfirmasi']);
        $this->actingAs($pelanggan)->post(route('riwayat.batal', $resBesok))
            ->assertSessionHas('success');
        $this->assertSame('Dibatalkan', $resBesok->fresh()->status);

        $resHariIni = Reservasi::create([
            'kode' => 'SMP-TODAY-0001',
            'kode_booking' => 'SMP-TODAY-0001',
            'user_id' => $pelanggan->id,
            'studio_id' => $studio->id,
            'tanggal' => now()->toDateString(),
            'jam_mulai' => '20:00:00',
            'jam_selesai' => '21:00:00',
            'durasi_jam' => 1,
            'subtotal' => 50000,
            'diskon' => 0,
            'total_harga' => 50000,
            'total_bayar' => 50000,
            'status' => 'Dikonfirmasi',
        ]);

        $this->actingAs($pelanggan)->post(route('riwayat.batal', $resHariIni))
            ->assertSessionHas('error');
        $this->assertSame('Dikonfirmasi', $resHariIni->fresh()->status);

        // 5. Studio & Fasilitas delete protection (FR-14, FR-15)
        $this->actingAs($admin)->delete(route('admin.studio.destroy', $studio))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('studios', ['id' => $studio->id]);

        $this->actingAs($admin)->delete(route('admin.fasilitas.destroy', $fasilitas))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('fasilitas', ['id' => $fasilitas->id]);

        // 6. Admin customer search & promo Ubah modal (FR-16, FR-19)
        Promo::create([
            'kode' => 'AKUSTIK20',
            'tipe_potongan' => 'persen',
            'potongan' => 20,
            'berlaku_mulai' => now()->subDay()->toDateString(),
            'berlaku_sampai' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($admin)->get(route('admin.promo.index'))
            ->assertOk()
            ->assertSee('Ubah Kode Promo');

        $this->actingAs($admin)->get(route('admin.users.index', ['cari' => '08555666777']))
            ->assertOk()
            ->assertSee('Budi Gitaris');

        $this->actingAs($admin)->get(route('admin.users.index', ['cari' => 'tidakada']))
            ->assertOk()
            ->assertSee('Pelanggan yang dicari tidak ditemukan.');
    }

    public function test_full_end_to_end_integration_ui_enhancements_and_studio_status_guard(): void
    {
        $admin = User::create([
            'name' => 'Admin Integrasi',
            'email' => 'admin.int@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08111222334',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Citra Vokalis',
            'email' => 'citra@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08555666778',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $studio = $this->createStudio();

        // 1. Acoustic backdrop, topbar z-index above hero, clean hero without hero-eq/highlight boxes, & button ripple CSS present
        $this->actingAs($pelanggan)->get(route('home'))
            ->assertOk()
            ->assertSee('btn-ripple-wave', false)
            ->assertSee('z-index: 1025', false)
            ->assertDontSee('hero-eq')
            ->assertDontSee('hero-highlight-chip')
            ->assertDontSee('#ffc107');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('btn-ripple-wave', false)
            ->assertSee('z-index: 1025', false)
            ->assertDontSee('#e8fffbab')
            ->assertDontSee('#ffc107');

        // 2. Favorite toggle & list integration
        $this->actingAs($pelanggan)->post(route('favorit.toggle', $studio))->assertSessionHas('success');
        $this->actingAs($pelanggan)->get(route('favorit.index'))->assertOk()->assertSee($studio->nama);

        // 3. Confirmed & finished session integrates into studio detail review form ($reservasiSiapUlas) and invoice
        $reservasi = Reservasi::create([
            'kode' => 'SMP-INT-0001',
            'kode_booking' => 'SMP-INT-0001',
            'user_id' => $pelanggan->id,
            'studio_id' => $studio->id,
            'tanggal' => now()->subDay()->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'durasi_jam' => 2,
            'subtotal' => 100000,
            'diskon' => 0,
            'total_harga' => 100000,
            'total_bayar' => 100000,
            'status' => 'Selesai',
        ]);

        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))
            ->assertOk()
            ->assertSee('Tambah Ulasan &amp; Rating Anda', false)
            ->assertSee('SMP-INT-0001');

        $this->actingAs($pelanggan)->get(route('riwayat.invoice', $reservasi))
            ->assertOk()
            ->assertSee('SMP-INT-0001')
            ->assertSee('brand-emblem')
            ->assertDontSee('table-warning');

        $this->actingAs($pelanggan)->getJson(route('riwayat.cek-status', $reservasi))
            ->assertOk()
            ->assertJson(['status' => 'Selesai']);

        // 4. Promo duplicate check with lowercase normalization
        Promo::create([
            'kode' => 'POSITIF10',
            'tipe_potongan' => 'persen',
            'potongan' => 10,
            'berlaku_mulai' => now()->subDay()->toDateString(),
            'berlaku_sampai' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($admin)->post(route('admin.promo.store'), [
            'kode' => 'positif10',
            'tipe_potongan' => 'persen',
            'potongan' => 10,
            'berlaku_mulai' => now()->toDateString(),
            'berlaku_sampai' => now()->addDays(5)->toDateString(),
        ])->assertSessionHasErrors('kode');

        // 5. Admin marks studio nonaktif -> hidden from active catalog & blocked from booking
        $this->actingAs($admin)->put(route('admin.studio.update', $studio), [
            'nama' => $studio->nama,
            'deskripsi' => $studio->deskripsi,
            'kapasitas' => $studio->kapasitas,
            'harga_per_jam' => $studio->harga_per_jam,
            'status' => 'nonaktif',
        ])->assertRedirect(route('admin.studio.index'));

        $this->actingAs($pelanggan)->get(route('booking.create', $studio))
            ->assertRedirect(route('studio.detail', $studio))
            ->assertSessionHas('error');

        $this->actingAs($pelanggan)->get(route('studio.detail', $studio))
            ->assertOk()
            ->assertSee('pemeliharaan (Nonaktif)');
    }

    public function test_new_studio_features_schedule_matrix_reschedule_profile_report_and_addons(): void
    {
        $admin = User::create([
            'name' => 'Admin Fitur',
            'email' => 'admin.fitur@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08111222335',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $pelanggan = User::create([
            'name' => 'Dika Drummer',
            'email' => 'dika@test.com',
            'password' => Hash::make('secret123'),
            'no_hp' => '08555666779',
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $studio = $this->createStudio();
        $besok = now()->addDay()->toDateString();
        $lusa = now()->addDays(2)->toDateString();

        // 1. Admin creates Add-On items & protects active rental add-on deletion
        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama' => 'Sewa Efek Gitar Pro',
            'deskripsi' => 'Multi-FX lengkap',
            'harga' => 25000,
            'satuan' => 'Per Sesi',
            'status' => 'aktif',
        ])->assertSessionHas('success');

        $addonSesi = LayananTambahan::where('nama', 'Sewa Efek Gitar Pro')->firstOrFail();

        $addonJam = LayananTambahan::create([
            'nama' => 'Keyboard Tambahan',
            'harga' => 15000,
            'satuan' => 'Per Jam',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)->get(route('admin.layanan.index'))
            ->assertOk()
            ->assertSee('Sewa Efek Gitar Pro');

        // 2. Booking includes Add-On gear rental & calculates subtotal properly (studio 50k*2=100k + 25k + 15k*2=30k = 155k)
        $this->actingAs($pelanggan)->get(route('booking.create', ['studio' => $studio->id, 'tanggal' => $besok, 'jam_mulai' => '14:00']))
            ->assertOk()
            ->assertSee('Sewa Efek Gitar Pro')
            ->assertSee('value="14:00"', false);

        $this->actingAs($pelanggan)->post(route('booking.store', $studio), [
            'tanggal' => $besok,
            'jam_mulai' => '14:00',
            'jam_selesai' => '16:00',
            'layanan_ids' => [$addonSesi->id, $addonJam->id],
        ])->assertRedirect();

        $reservasi = Reservasi::where('user_id', $pelanggan->id)->firstOrFail();
        $this->assertSame(55000, (int) $reservasi->biaya_tambahan);
        $this->assertSame(155000, (int) $reservasi->subtotal);
        $this->assertSame(155000, (int) $reservasi->total_bayar);
        $this->assertDatabaseHas('reservasi_layanan', ['reservasi_id' => $reservasi->id, 'nama_layanan' => 'Sewa Efek Gitar Pro', 'qty' => 1]);
        $this->assertDatabaseHas('reservasi_layanan', ['reservasi_id' => $reservasi->id, 'nama_layanan' => 'Keyboard Tambahan', 'qty' => 2]);

        // Active add-on cannot be deleted
        $this->actingAs($admin)->delete(route('admin.layanan.destroy', $addonSesi))
            ->assertSessionHas('error');

        // 3. Schedule Matrix renders cleanly for Customer & Admin, redirects Admin away from public jadwal
        $this->actingAs($pelanggan)->get(route('jadwal.index', ['tanggal' => $besok]))
            ->assertOk()
            ->assertSee('Jadwal Harian Semua Studio')
            ->assertSee('Terisi');

        $this->actingAs($admin)->get(route('jadwal.index', ['tanggal' => $besok]))
            ->assertRedirect(route('admin.jadwal.index', ['tanggal' => $besok]));

        $this->actingAs($admin)->get(route('admin.jadwal.index', ['tanggal' => $besok]))
            ->assertOk()
            ->assertSee('Papan Jadwal Harian Studio')
            ->assertSee('Dika Drummer');

        // 4. Detail page keeps Transfer Bank Mandiri unchanged & supports H-1 Reschedule
        $reservasi->update(['status' => 'Dikonfirmasi']);

        $this->actingAs($pelanggan)->get(route('riwayat.detail', $reservasi))
            ->assertOk()
            ->assertSee('Transfer Bank Mandiri')
            ->assertSee('1080031980353')
            ->assertSee('Reschedule Jadwal')
            ->assertSee('Sewa Efek Gitar Pro');

        $this->actingAs($pelanggan)->post(route('riwayat.reschedule', $reservasi), [
            'tanggal_baru' => $lusa,
            'jam_mulai_baru' => '16:00',
        ])->assertSessionHas('success');

        $reservasi->refresh();
        $this->assertSame($lusa, \Carbon\Carbon::parse($reservasi->tanggal)->toDateString());
        $this->assertSame('16:00:00', $reservasi->jam_mulai);
        $this->assertSame('18:00:00', $reservasi->jam_selesai);
        $this->assertSame(1, (int) $reservasi->reschedule_count);

        // Invoice also displays Add-On gear breakdown
        $this->actingAs($pelanggan)->get(route('riwayat.invoice', $reservasi))
            ->assertOk()
            ->assertSee('Sewa Efek Gitar Pro')
            ->assertSee('Keyboard Tambahan');

        // 5. Profile & Password update works for both Pelanggan and Admin
        $this->actingAs($pelanggan)->get(route('profil.edit'))->assertOk()->assertSee('Profil &amp; Keamanan Akun', false);
        $this->actingAs($pelanggan)->put(route('profil.update'), [
            'name' => 'Dika Percussion',
            'email' => 'dika@test.com',
            'no_hp' => '08999888777',
        ])->assertSessionHas('success');
        $this->assertSame('Dika Percussion', $pelanggan->fresh()->name);

        $this->actingAs($pelanggan)->put(route('profil.password'), [
            'current_password' => 'secret123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpass123', $pelanggan->fresh()->password));

        $this->actingAs($admin)->get(route('admin.profil.edit'))->assertOk()->assertSee('Profil &amp; Keamanan Admin', false);

        // 6. Admin Monthly Revenue Report without CSV/Excel export & streamlined sidebar/sub-tabs + Home kategori filter
        $bulanLusa = \Carbon\Carbon::parse($lusa)->month;
        $tahunLusa = \Carbon\Carbon::parse($lusa)->year;

        $this->actingAs($admin)->get(route('admin.laporan.index', ['bulan' => $bulanLusa, 'tahun' => $tahunLusa]))
            ->assertOk()
            ->assertSee('Laporan Pendapatan &amp; Rekap Sesi', false)
            ->assertSee('admin-subtabs')
            ->assertSee('155.000')
            ->assertSee('55.000')
            ->assertDontSee('Export CSV');

        $this->actingAs($admin)->get(route('admin.studio.index'))
            ->assertOk()
            ->assertSee('Studio &amp; Layanan', false)
            ->assertSee('admin-subtabs')
            ->assertDontSee('ratio-16x9');

        $this->actingAs($pelanggan)->get(route('home', ['kategori' => 'sedang']))
            ->assertOk()
            ->assertSee($studio->nama)
            ->assertSee('Band / Latihan');

        $this->actingAs($pelanggan)->get(route('favorit.index'))
            ->assertOk()
            ->assertDontSee('ratio-16x9');
    }
}
