<?php

namespace Modules\LokasiSensor\Models;

use Modules\Laporan\Models\Laporan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LokasiSensor extends Model
{
    use HasFactory;

    protected $table = 'lokasi_sensors';

    protected $fillable = [
        'nama_lokasi',
        'kecamatan',
        'deskripsi',
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }
}
