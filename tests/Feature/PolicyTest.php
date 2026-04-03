<?php

namespace Tests\Feature;

use App\Models\Kpi;
use App\Models\PeriodePenilaian;
use App\Models\Sekolah;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    protected Yayasan $yayasan;
    protected Sekolah $sekolah;
    protected User $superAdmin;
    protected User $adminSekolah;
    protected User $guru;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->yayasan = Yayasan::create(['nama' => 'Test Yayasan']);
        $this->sekolah = Sekolah::create([
            'yayasan_id' => $this->yayasan->id,
            'nama' => 'Test Sekolah',
            'npsn' => '12345678',
            'alamat' => 'Test Address',
            'telepon' => '081234567890',
        ]);

        $this->superAdmin = User::create([
            'sekolah_id' => null,
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        $this->adminSekolah = User::create([
            'sekolah_id' => $this->sekolah->id,
            'name' => 'Admin Sekolah',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_sekolah',
        ]);

        $this->guru = User::create([
            'sekolah_id' => $this->sekolah->id,
            'name' => 'Test Guru',
            'email' => 'guru@test.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'nip' => '199001012020121001',
        ]);
    }

    public function test_super_admin_can_manage_yayasan(): void
    {
        $this->assertTrue(Gate::forUser($this->superAdmin)->allows('manage-yayasan'));
        $this->assertFalse(Gate::forUser($this->adminSekolah)->allows('manage-yayasan'));
        $this->assertFalse(Gate::forUser($this->guru)->allows('manage-yayasan'));
    }

    public function test_super_admin_can_manage_sekolah(): void
    {
        $this->assertTrue(Gate::forUser($this->superAdmin)->allows('manage-sekolah'));
        $this->assertFalse(Gate::forUser($this->adminSekolah)->allows('manage-sekolah'));
        $this->assertFalse(Gate::forUser($this->guru)->allows('manage-sekolah'));
    }

    public function test_super_admin_can_manage_all_users(): void
    {
        $this->assertTrue(Gate::forUser($this->superAdmin)->allows('manage-all-users'));
        $this->assertFalse(Gate::forUser($this->adminSekolah)->allows('manage-all-users'));
        $this->assertFalse(Gate::forUser($this->guru)->allows('manage-all-users'));
    }

    public function test_admin_sekolah_and_atasan_can_view_peer_review_details(): void
    {
        $atasan = User::create([
            'sekolah_id' => $this->sekolah->id,
            'name' => 'Test Atasan',
            'email' => 'atasan@test.com',
            'password' => Hash::make('password123'),
            'role' => 'atasan',
        ]);

        $this->assertTrue(Gate::forUser($this->adminSekolah)->allows('view-peer-review-details'));
        $this->assertTrue(Gate::forUser($atasan)->allows('view-peer-review-details'));
        $this->assertFalse(Gate::forUser($this->guru)->allows('view-peer-review-details'));
    }

    public function test_yayasan_policy_authorization(): void
    {
        // Create a yayasan without sekolah for delete test
        $emptyYayasan = Yayasan::create(['nama' => 'Empty Yayasan']);

        $this->assertTrue($this->superAdmin->can('viewAny', Yayasan::class));
        $this->assertTrue($this->superAdmin->can('create', Yayasan::class));
        $this->assertTrue($this->superAdmin->can('update', $this->yayasan));
        $this->assertTrue($this->superAdmin->can('delete', $emptyYayasan));
        $this->assertFalse($this->superAdmin->can('delete', $this->yayasan)); // Has sekolah

        $this->assertFalse($this->adminSekolah->can('viewAny', Yayasan::class));
        $this->assertFalse($this->guru->can('create', Yayasan::class));
    }

    public function test_sekolah_policy_authorization(): void
    {
        $this->assertTrue($this->superAdmin->can('viewAny', Sekolah::class));
        $this->assertTrue($this->superAdmin->can('create', Sekolah::class));
        $this->assertTrue($this->superAdmin->can('update', $this->sekolah));

        $this->assertFalse($this->adminSekolah->can('viewAny', Sekolah::class));
        $this->assertTrue($this->adminSekolah->can('view', $this->sekolah));
    }

    public function test_kpi_policy_authorization(): void
    {
        $kpi = Kpi::create([
            'sekolah_id' => $this->sekolah->id,
            'nama_kpi' => 'Test KPI',
            'deskripsi' => 'Test Description',
            'bobot' => 10,
        ]);

        $this->assertTrue($this->superAdmin->can('viewAny', Kpi::class));
        $this->assertTrue($this->superAdmin->can('view', $kpi));
        $this->assertFalse($this->superAdmin->can('create', Kpi::class));

        $this->assertTrue($this->adminSekolah->can('viewAny', Kpi::class));
        $this->assertTrue($this->adminSekolah->can('create', Kpi::class));
        $this->assertTrue($this->adminSekolah->can('update', $kpi));
        $this->assertTrue($this->adminSekolah->can('delete', $kpi));

        $this->assertFalse($this->guru->can('create', Kpi::class));
    }

    public function test_periode_policy_authorization(): void
    {
        $periode = PeriodePenilaian::create([
            'sekolah_id' => $this->sekolah->id,
            'nama_periode' => 'Test Periode',
            'tanggal_mulai' => '2024-01-01',
            'tanggal_selesai' => '2024-06-30',
            'tahun_ajaran' => '2023/2024',
            'status' => 'nonaktif',
        ]);

        $this->assertTrue($this->superAdmin->can('viewAny', PeriodePenilaian::class));
        $this->assertTrue($this->superAdmin->can('view', $periode));
        $this->assertFalse($this->superAdmin->can('create', PeriodePenilaian::class));

        $this->assertTrue($this->adminSekolah->can('viewAny', PeriodePenilaian::class));
        $this->assertTrue($this->adminSekolah->can('create', PeriodePenilaian::class));
        $this->assertTrue($this->adminSekolah->can('update', $periode));
        $this->assertTrue($this->adminSekolah->can('delete', $periode));

        $this->assertFalse($this->guru->can('create', PeriodePenilaian::class));
    }

    public function test_user_policy_authorization(): void
    {
        $this->assertTrue($this->superAdmin->can('viewAny', User::class));
        $this->assertTrue($this->superAdmin->can('create', User::class));
        $this->assertTrue($this->superAdmin->can('update', $this->guru));
        $this->assertTrue($this->superAdmin->can('delete', $this->guru));

        $this->assertTrue($this->adminSekolah->can('viewAny', User::class));
        $this->assertTrue($this->adminSekolah->can('create', User::class));
        $this->assertTrue($this->adminSekolah->can('update', $this->guru));
        $this->assertFalse($this->adminSekolah->can('update', $this->superAdmin));

        $this->assertFalse($this->guru->can('viewAny', User::class));
        $this->assertTrue($this->guru->can('view', $this->guru));
        $this->assertTrue($this->guru->can('update', $this->guru));
        $this->assertFalse($this->guru->can('delete', $this->guru));
    }
}
