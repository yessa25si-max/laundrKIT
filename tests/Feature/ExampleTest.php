<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Admin');
    }

    public function test_admin_home_returns_successful_response(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@laundrkit.com'],
            ['name' => 'Admin LaundryKIT', 'password' => bcrypt('password'), 'role' => 'Admin']
        );

        $response = $this->actingAs($admin)->get('/admin-home');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin 🎀');
        $response->assertSee('Data Pelanggan');
        $response->assertSee('Data Layanan Cuci');
        $response->assertSee('Data Perlengkapan');
    }

    public function test_admin_url_variations_do_not_return_404(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@laundrkit.com'],
            ['name' => 'Admin LaundryKIT', 'password' => bcrypt('password'), 'role' => 'Admin']
        );

        $urls = ['/admin', '/admin/home', '/admin/dashboard', '/adminhome'];

        foreach ($urls as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200);
            $response->assertSee('Dashboard Admin 🎀');
        }
    }
}
