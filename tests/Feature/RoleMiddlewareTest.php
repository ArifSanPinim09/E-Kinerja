<?php

namespace Tests\Feature;

use App\Models\Sekolah;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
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

        // Define test routes
        Route::middleware(['auth', 'role:super_admin'])->get('/test-super-admin', function () {
            return 'Super Admin Access';
        });

        Route::middleware(['auth', 'role:admin_sekolah'])->get('/test-admin-sekolah', function () {
            return 'Admin Sekolah Access';
        });

        Route::middleware(['auth', 'role:super_admin,admin_sekolah'])->get('/test-multiple-roles', function () {
            return 'Multiple Roles Access';
        });
    }

    public function test_super_admin_can_access_super_admin_route(): void
    {
        $user = User::where('role', 'super_admin')->first();
        $this->actingAs($user);

        $response = $this->get('/test-super-admin');

        $response->assertStatus(200);
        $response->assertSee('Super Admin Access');
    }

    public function test_non_super_admin_cannot_access_super_admin_route(): void
    {
        $user = User::where('role', 'guru')->first();
        $this->actingAs($user);

        $response = $this->get('/test-super-admin');

        $response->assertStatus(403);
    }

    public function test_admin_sekolah_can_access_admin_sekolah_route(): void
    {
        $user = User::where('role', 'admin_sekolah')->first();
        $this->actingAs($user);

        $response = $this->get('/test-admin-sekolah');

        $response->assertStatus(200);
        $response->assertSee('Admin Sekolah Access');
    }

    public function test_multiple_roles_can_access_route(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        $this->actingAs($superAdmin);

        $response = $this->get('/test-multiple-roles');
        $response->assertStatus(200);

        $this->post('/logout');

        $adminSekolah = User::where('role', 'admin_sekolah')->first();
        $this->actingAs($adminSekolah);

        $response = $this->get('/test-multiple-roles');
        $response->assertStatus(200);
    }

    public function test_unauthorized_role_cannot_access_protected_route(): void
    {
        $user = User::where('role', 'guru')->first();
        $this->actingAs($user);

        $response = $this->get('/test-super-admin');

        $response->assertStatus(403);
        $response->assertSee('Anda tidak memiliki akses ke halaman ini');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/test-super-admin');

        $response->assertRedirect('/login');
    }
}
