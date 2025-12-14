<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Laporan\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Modules\LokasiSensor\Models\LokasiSensor;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalLokasi = LokasiSensor::count();
            $totalLaporan = Laporan::count();
            $laporanTerbaru = Laporan::with(['user', 'lokasiSensor'])
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalLokasi',
                'totalLaporan',
                'laporanTerbaru'
            ));
        } else {
            $laporanUser = Laporan::where('user_id', $user->id)
                ->with('lokasiSensor')
                ->latest()
                ->get();

            return view('dashboard.user', compact('laporanUser'));
        }
    }
}
