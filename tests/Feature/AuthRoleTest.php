<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. Akun Admin pertama ditambahkan via Seeder (Khusus role Admin tidak ada aksi register).
     */
    public function test_admin_account_is_seeded_with_admin_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@laundrkit.com',
            'role' => 'Admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@laundrkit.com',
            'role' => 'Pelanggan',
        ]);
    }

    /**
     * 2. Halaman Registrasi -> setelah mendaftar, user otomatis mendapat role "Pelanggan".
     */
    public function test_registration_automatically_assigns_pelanggan_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aisyah',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'name' => 'Siti Aisyah',
            'role' => 'Pelanggan',
        ]);
    }

    /**
     * 3. Login Admin -> otomatis membaca role Admin dan menampilkan name role di sidebar/topbar.
     */
    public function test_admin_login_redirects_to_admin_dashboard_and_displays_role_in_sidebar(): void
    {
        $admin = User::create([
            'name' => 'Super Admin LaundrKIT',
            'email' => 'admin.utama@laundrkit.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        $response = $this->post('/auth', [
            'username' => 'admin.utama@laundrkit.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin-home');
        $this->assertAuthenticatedAs($admin);

        // Kunjungi halaman admin-home dan pastikan name role 'Admin' ditampilkan di sidebar & topbar
        $dashboardResponse = $this->actingAs($admin)->get('/admin-home');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Role: Admin');
        $dashboardResponse->assertSee('Super Admin LaundrKIT');
    }

    /**
     * 4. Login Pelanggan -> otomatis membaca role Pelanggan dan menampilkan name role di header.
     */
    public function test_pelanggan_login_redirects_to_home_and_displays_role_in_header(): void
    {
        $pelanggan = User::create([
            'name' => 'Rina Melati',
            'email' => 'rina@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $response = $this->post('/auth', [
            'username' => 'rina@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($pelanggan);

        // Kunjungi halaman depan dan pastikan name role 'Pelanggan' ditampilkan di header navbar
        $homeResponse = $this->actingAs($pelanggan)->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Role: Pelanggan');
        $homeResponse->assertSee('Rina Melati');
    }

    /**
     * 5. Authorization: Pelanggan dicegah mengakses Dashboard Admin (Akses ditolak).
     */
    public function test_authorization_blocks_pelanggan_from_accessing_admin_dashboard(): void
    {
        $pelanggan = User::create([
            'name' => 'Pelanggan Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $response = $this->actingAs($pelanggan)->get('/admin-home');

        $response->assertRedirect('/');
        $response->assertSessionHas('error', 'Akses ditolak! Anda login sebagai Pelanggan dan tidak memiliki izin akses Administrator.');
    }

    /**
     * 6. Authorization: Pengguna yang belum login dicegah mengakses Dashboard Admin.
     */
    public function test_authorization_redirects_unauthenticated_user_to_login_page(): void
    {
        $response = $this->get('/admin-home');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    /**
     * 7. Halaman Lupa Password menampilkan form dengan inputan email dan password baru.
     */
    public function test_forgot_password_page_renders_properly(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Lupa Password?');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    /**
     * 8. Halaman Lupa Password -> reset password dengan password baru berhasil.
     */
    public function test_user_can_reset_password_with_new_password_and_login(): void
    {
        $user = User::create([
            'name' => 'Hendra Setiawan',
            'email' => 'hendra@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'Pelanggan',
        ]);

        // Proses reset password dengan password baru
        $response = $this->post('/forgot-password', [
            'email' => 'hendra@example.com',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        // Pastikan password di database sudah berubah dan dapat digunakan untuk login
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword456', $user->password));

        // Coba login dengan password baru
        $loginResponse = $this->post('/auth', [
            'username' => 'hendra@example.com',
            'password' => 'newpassword456',
        ]);

        $loginResponse->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 9. Proses Logout berhasil untuk pengguna terautentikasi.
     */
    public function test_user_can_logout_successfully(): void
    {
        $user = User::create([
            'name' => 'Testing Logout',
            'email' => 'logout@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $response->assertSessionHas('success');
    }
}
