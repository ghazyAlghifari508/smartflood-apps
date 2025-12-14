<?php

namespace Modules\LokasiSensor\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\LokasiSensor\Models\LokasiSensor;

class LokasiSensorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $lokasi_sensors = LokasiSensor::all();
        return view('lokasisensor::index', compact('lokasi_sensors'));
    }

    public function create()
    {
        return view('lokasisensor::create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $lokasi = LokasiSensor::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil ditambahkan!',
                'data' => $lokasi
            ]);
        }

        return redirect()->route('lokasi.index')->with('success', 'Lokasi sensor berhasil ditambahkan!');
    }

    public function edit(LokasiSensor $lokasiSensor)
    {
        return view('lokasisensor::edit', ['lokasi_sensor' => $lokasiSensor]);
    }

    public function update(Request $request, LokasiSensor $lokasiSensor)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $lokasiSensor->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil diperbarui!',
                'data' => $lokasiSensor
            ]);
        }

        return redirect()->route('lokasi.index')->with('success', 'Lokasi sensor berhasil diperbarui!');
    }

    public function destroy(Request $request, LokasiSensor $lokasiSensor)
    {
        $lokasiSensor->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi sensor berhasil dihapus!'
            ]);
        }

        return redirect()->route('lokasi.index')->with('success', 'Lokasi sensor berhasil dihapus!');
    }

    public function show(LokasiSensor $lokasiSensor)
    {
        if (request()->ajax()) {
            return response()->json($lokasiSensor);
        }
        return view('lokasisensor::show', ['lokasi_sensor' => $lokasiSensor]);
    }
}
