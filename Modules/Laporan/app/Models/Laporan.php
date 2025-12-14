<?php

namespace Modules\Laporan\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Modules\LokasiSensor\Models\LokasiSensor;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'user_id',
        'lokasi_sensor_id',
        'ketinggian_air',
        'status_risiko',
        'deskripsi',
        'foto_bukti',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lokasiSensor()
    {
        return $this->belongsTo(LokasiSensor::class);
    }
}
