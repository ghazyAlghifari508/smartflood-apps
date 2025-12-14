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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Module seeders
        if (class_exists(\Modules\LokasiSensor\Database\Seeders\LokasiSensorSeeder::class)) {
            $this->call(\Modules\LokasiSensor\Database\Seeders\LokasiSensorSeeder::class);
        }

        if (class_exists(\Modules\Laporan\Database\Seeders\LaporanSeeder::class)) {
            $this->call(\Modules\Laporan\Database\Seeders\LaporanSeeder::class);
        }
    }
}
