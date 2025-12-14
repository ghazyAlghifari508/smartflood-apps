<?php

namespace Modules\Laporan\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanSeeder extends Seeder
{
    public function run()
    {
        // create a sample laporan if users and lokasi_sensors exist
        $user = DB::table('users')->first();
        $lokasi = DB::table('lokasi_sensors')->first();

        if ($user && $lokasi) {
            DB::table('laporans')->insert([
                'user_id' => $user->id,
                'lokasi_sensor_id' => $lokasi->id,
                'ketinggian_air' => 120,
                'status_risiko' => 'tinggi',
                'deskripsi' => 'Contoh laporan: air naik cepat setelah hujan deras.',
                'foto_bukti' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
