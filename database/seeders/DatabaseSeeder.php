<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KecamatanSlemanSeeder::class,  // 1. harus duluan (FK target)
            PuskesmasSeeder::class,         // 2. butuh kecamatan_id
        ]);
    }
}
