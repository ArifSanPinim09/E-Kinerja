<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Uncomment seeder yang ingin dijalankan:

        // Seeder untuk Super Admin saja (untuk manual testing)
        $this->call([
            SuperAdminSeeder::class,
        ]);

        // Seeder lengkap dengan semua data (untuk development/demo)
        // $this->call([
        //     CompleteDataSeeder::class,
        // ]);
    }
}
