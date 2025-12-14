<?php

namespace Modules\Laporan\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Laporan\Models\Laporan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\LokasiSensor\Models\LokasiSensor;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->latest()->paginate(10);
        } else {
            $laporans = Laporan::where('user_id', $user->id)
                ->with('lokasiSensor')
                ->latest()
                ->paginate(10);
        }

        return view('laporan::index', compact('laporans'));
    }

    public function create()
    {
        $lokasis = LokasiSensor::all();
        return view('laporan::create', compact('lokasis'));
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

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dibuat!',
                'data' => $laporan->load(['user', 'lokasiSensor'])
            ]);
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Laporan $laporan)
    {
        $this->authorize('view', $laporan);

        if (request()->ajax()) {
            return response()->json($laporan->load(['user', 'lokasiSensor']));
        }

        return view('laporan::show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        $this->authorize('update', $laporan);
        $lokasis = LokasiSensor::all();
        return view('laporan::edit', compact('laporan', 'lokasis'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $this->authorize('update', $laporan);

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

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil diperbarui!',
                'data' => $laporan->load(['user', 'lokasiSensor'])
            ]);
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Request $request, Laporan $laporan)
    {
        $this->authorize('delete', $laporan);

        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dihapus!'
            ]);
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus!');
    }
}
