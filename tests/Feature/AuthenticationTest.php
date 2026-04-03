<?php

namespace Tests\Feature;

use App\Models\Sekolah;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $yayasan = Yayasan::create(['nama' => 'Test Yayasan']);
        $sekolah = Sekolah::create([
            'yayasan_id' => $yayasan->id,
            'nama' => 'Test Sekolah',
            'npsn' => '12345678',
            'alamat' => 'Test Address',
            'telepon' => '081234567890',
        ]);

        // Create test users
        User::create([
            'sekolah_id' => null,
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        User::create([
            'sekolah_id' => $sekolah->id,
            'name' => 'Admin Sekolah',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_sekolah',
        ]);

        User::create([
            'sekolah_id' => $sekolah->id,
            'name' => 'Test Guru',
            'email' => 'guru@test.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'nip' => '199001012020121001',
        ]);
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login e-Kinerja Guru');
    }

    public function test_users_can_authenticate_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'superadmin@test.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('super-admin.dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'email' => 'superadmin@test.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_users_are_redirected_to_role_specific_dashboard(): void
    {
        // Test super admin redirect
        $response = $this->post('/login', [
            'email' => 'superadmin@test.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect(route('super-admin.dashboard'));

        $this->post('/logout');

        // Test admin sekolah redirect
        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect(route('admin-sekolah.dashboard'));

        $this->post('/logout');

        // Test guru redirect
        $response = $this->post('/login', [
            'email' => 'guru@test.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect(route('guru.dashboard'));
    }

    public function test_authenticated_users_can_logout(): void
    {
        $user = User::where('email', 'superadmin@test.com')->first();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    public function test_login_validation_requires_email_and_password(): void
    {
        $response = $this->post('/login', []);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_validation_requires_valid_email_format(): void
    {
        $response = $this->post('/login', [
            'email' => 'not-an-email',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_login_validation_requires_minimum_password_length(): void
    {
        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::where('email', 'superadmin@test.com')->first();
        $this->actingAs($user);

        $response = $this->get('/super-admin/dashboard');

        $response->assertStatus(200);
    }
}
