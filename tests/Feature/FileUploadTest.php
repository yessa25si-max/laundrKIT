<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_page(): void
    {
        $response = $this->get(route('profile.edit'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_upload_and_replace_profile_image(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti.profil@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $firstFile = UploadedFile::fake()->image('first-avatar.jpg', 200, 200);

        $firstResponse = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Siti Aminah',
            'email' => 'siti.profil@example.com',
            'profile_image' => $firstFile,
        ]);

        $firstResponse->assertRedirect(route('profile.edit'));
        $firstResponse->assertSessionHas('success');

        $user->refresh();
        $firstPath = $user->profile_image;

        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $secondFile = UploadedFile::fake()->image('second-avatar.png', 300, 300);

        $secondResponse = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Siti Updated',
            'email' => 'siti.profil@example.com',
            'profile_image' => $secondFile,
        ]);

        $secondResponse->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Siti Updated', $user->name);
        $this->assertNotSame($firstPath, $user->profile_image);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($user->profile_image);
    }

    public function test_authenticated_user_can_remove_existing_profile_image(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.jpg');
        $storedPath = $file->store('profile-images', 'public');

        $user = User::create([
            'name' => 'Budi Profil',
            'email' => 'budi.profil@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
            'profile_image' => $storedPath,
        ]);

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Budi Profil',
            'email' => 'budi.profil@example.com',
            'remove_profile_image' => '1',
        ]);

        $response->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertNull($user->profile_image);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_profile_image_rejects_non_image_file(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Rani',
            'email' => 'rani@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'name' => 'Rani',
                'email' => 'rani@example.com',
                'profile_image' => $invalidFile,
            ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasErrors(['profile_image']);
    }

    public function test_admin_user_crud_supports_profile_image_upload_and_cleanup(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin.crud@example.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        $avatar = UploadedFile::fake()->image('user-photo.jpg');

        $storeResponse = $this->actingAs($admin)->post(route('user.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasir@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'profile_image' => $avatar,
        ]);

        $storeResponse->assertRedirect(route('user.index'));

        $createdUser = User::where('email', 'kasir@example.com')->firstOrFail();
        $this->assertNotNull($createdUser->profile_image);
        Storage::disk('public')->assertExists($createdUser->profile_image);

        $storedPath = $createdUser->profile_image;

        $deleteResponse = $this->actingAs($admin)->delete(route('user.destroy', $createdUser->id));
        $deleteResponse->assertRedirect(route('user.index'));

        Storage::disk('public')->assertMissing($storedPath);
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }

    public function test_admin_can_upload_multiple_images_for_layanan_and_display_on_guest_home(): void
    {
        Storage::fake('public');

        $imageOne = UploadedFile::fake()->image('paket-1.jpg', 600, 400);
        $imageTwo = UploadedFile::fake()->image('paket-2.png', 600, 400);

        $response = $this->post(route('layanan.store'), [
            'kode_layanan' => 'LYN-MULTI-01',
            'nama_layanan' => 'Cuci Karpet & Bedcover Galeri',
            'kategori' => 'Cuci Satuan',
            'harga' => 35000,
            'satuan' => 'Pcs',
            'durasi_jam' => 24,
            'deskripsi' => 'Layanan dengan banyak foto di halaman guest.',
            'images' => [$imageOne, $imageTwo],
        ]);

        $response->assertRedirect(route('layanan.index'));
        $response->assertSessionHas('success', 'Data Layanan Cuci baru berhasil ditambahkan!');

        $layanan = Layanan::with('images')->where('kode_layanan', 'LYN-MULTI-01')->firstOrFail();
        $this->assertCount(2, $layanan->images);

        foreach ($layanan->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }

        $guestResponse = $this->get(route('home'));
        $guestResponse->assertStatus(200);
        $guestResponse->assertSee('Cuci Karpet &amp; Bedcover Galeri', false);
        $guestResponse->assertSee('2 Foto');
        $guestResponse->assertSee($layanan->images[0]->url, false);
        $guestResponse->assertSee($layanan->images[1]->url, false);
    }

    public function test_layanan_multiple_upload_rejects_invalid_image_file(): void
    {
        Storage::fake('public');

        $validImage = UploadedFile::fake()->image('valid.jpg');
        $invalidFile = UploadedFile::fake()->create('malware.txt', 50, 'text/plain');

        $response = $this->from(route('layanan.create'))->post(route('layanan.store'), [
            'kode_layanan' => 'LYN-BAD-01',
            'nama_layanan' => 'Layanan Gagal',
            'kategori' => 'Cuci Kiloan',
            'harga' => 10000,
            'satuan' => 'Kg',
            'durasi_jam' => 24,
            'images' => [$validImage, $invalidFile],
        ]);

        $response->assertRedirect(route('layanan.create'));
        $response->assertSessionHasErrors(['images.1']);
        $this->assertDatabaseMissing('layanan', ['kode_layanan' => 'LYN-BAD-01']);
    }

    public function test_admin_can_delete_selected_layanan_images_and_add_new_ones_on_update(): void
    {
        Storage::fake('public');

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-EDIT-IMG',
            'nama_layanan' => 'Cuci Jas Premium',
            'kategori' => 'Dry Clean',
            'harga' => 50000,
            'satuan' => 'Pcs',
            'durasi_jam' => 48,
        ]);

        $oldPathOne = UploadedFile::fake()->image('old-1.jpg')->store('layanan-images', 'public');
        $oldPathTwo = UploadedFile::fake()->image('old-2.jpg')->store('layanan-images', 'public');

        $imgOne = $layanan->images()->create(['image_path' => $oldPathOne, 'original_name' => 'old-1.jpg', 'sort_order' => 1]);
        $imgTwo = $layanan->images()->create(['image_path' => $oldPathTwo, 'original_name' => 'old-2.jpg', 'sort_order' => 2]);

        $newImage = UploadedFile::fake()->image('new-3.webp');

        $response = $this->put(route('layanan.update', $layanan->layanan_id), [
            'kode_layanan' => 'LYN-EDIT-IMG',
            'nama_layanan' => 'Cuci Jas Premium Updated',
            'kategori' => 'Dry Clean',
            'harga' => 55000,
            'satuan' => 'Pcs',
            'durasi_jam' => 48,
            'delete_images' => [$imgOne->id],
            'images' => [$newImage],
        ]);

        $response->assertRedirect(route('layanan.index'));

        $layanan->refresh();
        $layanan->load('images');

        $this->assertCount(2, $layanan->images);
        Storage::disk('public')->assertMissing($oldPathOne);
        Storage::disk('public')->assertExists($oldPathTwo);
        $this->assertDatabaseMissing('layanan_images', ['id' => $imgOne->id]);
        $this->assertDatabaseHas('layanan_images', ['id' => $imgTwo->id]);

        $addedImage = $layanan->images->where('id', '!=', $imgTwo->id)->first();
        $this->assertNotNull($addedImage);
        Storage::disk('public')->assertExists($addedImage->image_path);
    }

    public function test_deleting_layanan_removes_all_uploaded_image_files(): void
    {
        Storage::fake('public');

        $layanan = Layanan::create([
            'kode_layanan' => 'LYN-DEL-IMG',
            'nama_layanan' => 'Cuci Sepatu',
            'kategori' => 'Cuci Satuan',
            'harga' => 25000,
            'satuan' => 'Pcs',
            'durasi_jam' => 24,
        ]);

        $pathOne = UploadedFile::fake()->image('shoe-1.jpg')->store('layanan-images', 'public');
        $pathTwo = UploadedFile::fake()->image('shoe-2.jpg')->store('layanan-images', 'public');

        $layanan->images()->create(['image_path' => $pathOne, 'original_name' => 'shoe-1.jpg', 'sort_order' => 1]);
        $layanan->images()->create(['image_path' => $pathTwo, 'original_name' => 'shoe-2.jpg', 'sort_order' => 2]);

        $response = $this->delete(route('layanan.destroy', $layanan->layanan_id));

        $response->assertRedirect(route('layanan.index'));
        Storage::disk('public')->assertMissing($pathOne);
        Storage::disk('public')->assertMissing($pathTwo);
        $this->assertDatabaseMissing('layanan', ['layanan_id' => $layanan->layanan_id]);
        $this->assertDatabaseCount('layanan_images', 0);
    }
}
