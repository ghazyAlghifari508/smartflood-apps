<?php

namespace App\Http\Controllers\Api;

use App\Models\LokasiSensor;
use Illuminate\Http\Request;
use Modules\Laporan\Models\Laporan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->get();
        } else {
            $laporans = Laporan::where('user_id', $user->id)
                ->with('lokasiSensor')
                ->get();
        }

        return response()->json([
            'message' => 'Laporan retrieved successfully',
            'data' => $laporans,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|integer|min:0',
            'status_risiko' => 'required|in:rendah,sedang,tinggi,kritis',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('laporan', $filename, 'public');
            $validated['foto_bukti'] = 'laporan/' . $filename;
        }

        $laporan = Laporan::create($validated);

        return response()->json([
            'message' => 'Laporan created successfully',
            'data' => $laporan->load(['user', 'lokasiSensor']),
        ], 201);
    }

    public function show(Laporan $laporan)
    {
        if (Auth::user()->isUser() && Auth::user()->id !== $laporan->user_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'message' => 'Laporan retrieved successfully',
            'data' => $laporan->load(['user', 'lokasiSensor']),
        ], 200);
    }

    public function update(Request $request, Laporan $laporan)
    {
        if (Auth::user()->isUser() && Auth::user()->id !== $laporan->user_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|integer|min:0',
            'status_risiko' => 'required|in:rendah,sedang,tinggi,kritis',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('foto_bukti')) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('laporan', $filename, 'public');
            $validated['foto_bukti'] = 'laporan/' . $filename;
        }

        $laporan->update($validated);

        return response()->json([
            'message' => 'Laporan updated successfully',
            'data' => $laporan->load(['user', 'lokasiSensor']),
        ], 200);
    }

    public function destroy(Laporan $laporan)
    {
        if (Auth::user()->isAdmin() || Auth::user()->id === $laporan->user_id) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }

            $laporan->delete();

            return response()->json([
                'message' => 'Laporan deleted successfully',
            ], 200);
        }

        return response()->json([
            'message' => 'Unauthorized',
        ], 403);
    }
}
