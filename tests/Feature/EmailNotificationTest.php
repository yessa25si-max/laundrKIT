<?php

namespace Tests\Feature;

use App\Mail\PasswordSetupMail;
use App\Mail\TransaksiSelesaiMail;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class EmailNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_password_setup_email_with_expiring_token(): void
    {
        Mail::fake();
        $this->freezeTime();

        $response = $this->post('/register', [
            'name' => 'Dewi Kartika',
            'email' => 'dewi@example.com',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();

        $this->assertDatabaseHas('users', [
            'email' => 'dewi@example.com',
            'name' => 'Dewi Kartika',
            'role' => 'Pelanggan',
            'password' => null,
        ]);

        $tokenRecord = DB::table('password_setup_tokens')
            ->where('email', 'dewi@example.com')
            ->first();

        $this->assertNotNull($tokenRecord);
        $this->assertNull($tokenRecord->used_at);

        Mail::assertSent(PasswordSetupMail::class, function (PasswordSetupMail $mail): bool {
            return $mail->hasTo('dewi@example.com')
                && str_contains($mail->setupUrl, '/setup-password/')
                && str_contains($mail->setupUrl, 'email=dewi%40example.com');
        });
    }

    public function test_password_setup_mailable_renders_expected_content(): void
    {
        $user = new User([
            'name' => 'Dewi Kartika',
            'email' => 'dewi@example.com',
        ]);
        $setupUrl = 'http://localhost:8000/setup-password/sampletoken?email=dewi%40example.com';

        $mailable = new PasswordSetupMail($user, $setupUrl, 60);

        $mailable->assertSeeInHtml('Dewi Kartika');
        $mailable->assertSeeInHtml('Atur Password Sekarang');
        $mailable->assertSeeInHtml('60 menit');
        $mailable->assertSeeInHtml($setupUrl);
    }

    public function test_registration_shows_failure_notification_when_email_sending_fails(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('gagal@example.com')
            ->andThrow(new \RuntimeException('SMTP connection refused'));

        $response = $this->post('/register', [
            'name' => 'User Gagal Email',
            'email' => 'gagal@example.com',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'email' => 'gagal@example.com',
            'role' => 'Pelanggan',
        ]);
    }

    public function test_user_can_set_password_via_valid_token_link_and_cannot_reuse_it(): void
    {
        Mail::fake();
        $capturedUrl = '';

        $this->post('/register', [
            'name' => 'Rizky Ramadhan',
            'email' => 'rizky@example.com',
        ]);

        Mail::assertSent(PasswordSetupMail::class, function (PasswordSetupMail $mail) use (&$capturedUrl): bool {
            $capturedUrl = $mail->setupUrl;

            return true;
        });

        $path = (string) parse_url($capturedUrl, PHP_URL_PATH);
        $token = Str::afterLast($path, '/');

        // 1. Buka halaman pengaturan password
        $formResponse = $this->get($capturedUrl);
        $formResponse->assertStatus(200);
        $formResponse->assertSee('Atur Password Akun');
        $formResponse->assertSee('rizky@example.com');

        // 2. Simpan password baru
        $submitResponse = $this->post(route('password.setup.store'), [
            'token' => $token,
            'email' => 'rizky@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $submitResponse->assertRedirect(route('login'));
        $submitResponse->assertSessionHas('success');

        $user = User::where('email', 'rizky@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotNull($user->email_verified_at);

        // 3. Coba login menggunakan password baru
        $loginResponse = $this->post('/auth', [
            'username' => 'rizky@example.com',
            'password' => 'rahasia123',
        ]);
        $loginResponse->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        // 4. Token yang sudah digunakan tidak dapat dipakai lagi
        $reuseResponse = $this->get($capturedUrl);
        $reuseResponse->assertStatus(200);
        $reuseResponse->assertSee('Link Tidak Valid / Kedaluwarsa');
        $reuseResponse->assertSee('sudah pernah digunakan');
    }

    public function test_expired_password_setup_token_is_rejected_and_can_be_resent(): void
    {
        Mail::fake();
        $capturedUrl = '';

        $this->post('/register', [
            'name' => 'Token Expired',
            'email' => 'expired@example.com',
        ]);

        Mail::assertSent(PasswordSetupMail::class, function (PasswordSetupMail $mail) use (&$capturedUrl): bool {
            $capturedUrl = $mail->setupUrl;

            return true;
        });

        // Majukan waktu melewati batas berlaku 60 menit
        $this->travel(61)->minutes();

        $expiredResponse = $this->get($capturedUrl);
        $expiredResponse->assertStatus(200);
        $expiredResponse->assertSee('sudah kedaluwarsa');
        $expiredResponse->assertSee('Kirim Ulang Link Atur Password');

        // Kirim ulang link baru
        $resendResponse = $this->post(route('password.setup.resend'), [
            'email' => 'expired@example.com',
        ]);

        $resendResponse->assertRedirect(route('login'));
        $resendResponse->assertSessionHas('success');

        Mail::assertSent(PasswordSetupMail::class, 2);
    }

    public function test_custom_condition_sends_email_when_transaksi_status_becomes_selesai(): void
    {
        Mail::fake();

        $pelanggan = Pelanggan::create([
            'first_name' => 'Farhan',
            'last_name' => 'Hidayat',
            'email' => 'farhan@example.com',
            'phone' => '081234567890',
        ]);

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-MAIL',
            'nama_layanan' => 'Cuci Setrika Express',
            'kategori' => 'Cuci Kiloan',
            'harga' => 12000,
            'satuan' => 'Kg',
            'durasi_jam' => 6,
        ]);

        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-MAIL-001',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 3.0,
            'total_biaya' => 36000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Diproses',
            'status_pembayaran' => 'Belum Lunas',
        ]);

        // Update masih ke Diproses -> tidak boleh mengirim email selesai
        $this->put(route('transaksi.update', $transaksi->transaksi_id), [
            'kode_transaksi' => 'TRX-MAIL-001',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 3.0,
            'total_biaya' => 36000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Diproses',
            'status_pembayaran' => 'Belum Lunas',
        ]);

        Mail::assertNothingSent();

        // Update status menjadi Selesai -> wajib kirim email otomatis ke pelanggan
        $response = $this->put(route('transaksi.update', $transaksi->transaksi_id), [
            'kode_transaksi' => 'TRX-MAIL-001',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 3.0,
            'total_biaya' => 36000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Selesai',
            'status_pembayaran' => 'Lunas',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHas('success');

        Mail::assertSent(TransaksiSelesaiMail::class, function (TransaksiSelesaiMail $mail): bool {
            return $mail->hasTo('farhan@example.com')
                && $mail->transaksi->kode_transaksi === 'TRX-MAIL-001';
        });

        // Update ulang saat status sudah Selesai -> tidak mengirim email duplikat
        Mail::fake();
        $this->put(route('transaksi.update', $transaksi->transaksi_id), [
            'kode_transaksi' => 'TRX-MAIL-001',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 3.0,
            'total_biaya' => 36000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Selesai',
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Sudah dikemas rapi',
        ]);

        Mail::assertNothingSent();
    }

    public function test_transaksi_selesai_mailable_renders_order_details(): void
    {
        $pelanggan = Pelanggan::create([
            'first_name' => 'Intan',
            'last_name' => 'Permata',
            'email' => 'intan@example.com',
            'phone' => '081999888777',
        ]);

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-INTAN',
            'nama_layanan' => 'Dry Cleaning Jas',
            'kategori' => 'Dry Clean',
            'harga' => 35000,
            'satuan' => 'Pcs',
            'durasi_jam' => 24,
        ]);

        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-INTAN-77',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 2.0,
            'total_biaya' => 70000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Selesai',
            'status_pembayaran' => 'Lunas',
        ])->load(['pelanggan', 'layanan']);

        $mailable = new TransaksiSelesaiMail(
            $transaksi,
            'http://localhost:8000/?tracking_code=TRX-INTAN-77#tracking',
        );

        $mailable->assertSeeInHtml('Intan Permata');
        $mailable->assertSeeInHtml('TRX-INTAN-77');
        $mailable->assertSeeInHtml('Dry Cleaning Jas');
        $mailable->assertSeeInHtml('Rp 70.000');
        $mailable->assertSeeInHtml('Lunas');
    }

    public function test_custom_email_failure_does_not_abort_transaksi_update_and_sets_warning(): void
    {
        $pelanggan = Pelanggan::create([
            'first_name' => 'Bima',
            'last_name' => 'Sakti',
            'email' => 'bima@example.com',
        ]);

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-BIMA',
            'nama_layanan' => 'Cuci Lipat',
            'kategori' => 'Cuci Kiloan',
            'harga' => 7000,
            'satuan' => 'Kg',
            'durasi_jam' => 24,
        ]);

        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-BIMA-01',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 2.0,
            'total_biaya' => 14000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Baru',
            'status_pembayaran' => 'Belum Lunas',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->with('bima@example.com')
            ->andThrow(new \RuntimeException('SMTP timeout'));

        $response = $this->put(route('transaksi.update', $transaksi->transaksi_id), [
            'kode_transaksi' => 'TRX-BIMA-01',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 2.0,
            'total_biaya' => 14000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Selesai',
            'status_pembayaran' => 'Belum Lunas',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHas('warning');
        $this->assertDatabaseHas('transaksi', [
            'transaksi_id' => $transaksi->transaksi_id,
            'status' => 'Selesai',
        ]);
    }

    public function test_custom_condition_sends_email_when_transaksi_created_directly_as_selesai(): void
    {
        Mail::fake();

        $pelanggan = Pelanggan::create([
            'first_name' => 'Surya',
            'last_name' => 'Kencana',
            'email' => 'surya@example.com',
        ]);

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-SURYA',
            'nama_layanan' => 'Cuci Express',
            'kategori' => 'Cuci Kiloan',
            'harga' => 12000,
            'satuan' => 'Kg',
            'durasi_jam' => 3,
        ]);

        $response = $this->post(route('transaksi.store'), [
            'kode_transaksi' => 'TRX-SURYA-01',
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'layanan_id' => $layanan->layanan_id,
            'berat_jumlah' => 2.0,
            'total_biaya' => 24000,
            'tgl_masuk' => '2026-12-13',
            'status' => 'Selesai',
            'status_pembayaran' => 'Lunas',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHas('success');

        Mail::assertSent(TransaksiSelesaiMail::class, function (TransaksiSelesaiMail $mail): bool {
            return $mail->hasTo('surya@example.com')
                && $mail->transaksi->kode_transaksi === 'TRX-SURYA-01';
        });
    }
}
