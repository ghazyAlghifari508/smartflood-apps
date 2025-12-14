<?php

namespace Modules\LokasiSensor\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LokasiSensorSeeder extends Seeder
{
    public function run()
    {
        DB::table('lokasi_sensors')->insert([
            [
                'nama_lokasi' => 'Sungai Cijagra',
                'kecamatan' => 'Ciparay',
                'deskripsi' => 'Lokasi rawan banjir di hilir sungai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'Jalan Raya Banjar',
                'kecamatan' => 'Banjar',
                'deskripsi' => 'Titik langganan genangan saat hujan lebat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
