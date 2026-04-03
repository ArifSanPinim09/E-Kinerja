<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin account
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@ekinerja.sch.id',
            'password' => Hash::make('SuperAdmin123!'),
            'role' => 'super_admin',
            'sekolah_id' => null, // Super admin tidak terikat ke sekolah tertentu
            'nip' => null,
            'mata_pelajaran' => null,
            'email_verified_at' => now(),
        ]);

        $this->command->info('Super Admin account created successfully!');
        $this->command->info('Email: superadmin@ekinerja.sch.id');
        $this->command->info('Password: SuperAdmin123!');
    }
}
