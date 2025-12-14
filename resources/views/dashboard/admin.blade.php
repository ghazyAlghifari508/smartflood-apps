@extends('layouts.main')

@section('title', 'Dashboard Admin - SmartFlood')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h2 class="page-title">Dashboard Admin</h2>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <h5>Total Lokasi Sensor</h5>
                <div class="number">{{ $totalLokasi }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <h5>Total Laporan Banjir</h5>
                <div class="number">{{ $totalLaporan }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Laporan Terbaru</h5>
                </div>
                <div class="card-body">
                    @if ($laporanTerbaru->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Pelapor</th>
                                        <th>Lokasi</th>
                                        <th>Ketinggian Air (cm)</th>
                                        <th>Status Risiko</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporanTerbaru as $laporan)
                                        <tr>
                                            <td>{{ $laporan->created_at->format('d M Y H:i') }}</td>
                                            <td>{{ $laporan->user->name }}</td>
                                            <td>{{ $laporan->lokasiSensor->nama_lokasi }}</td>
                                            <td><strong>{{ $laporan->ketinggian_air }} cm</strong></td>
                                            <td>
                                                @if ($laporan->status_risiko == 'rendah')
                                                    <span class="badge badge-rendah">Rendah</span>
                                                @elseif($laporan->status_risiko == 'sedang')
                                                    <span class="badge badge-sedang">Sedang</span>
                                                @elseif($laporan->status_risiko == 'tinggi')
                                                    <span class="badge badge-tinggi">Tinggi</span>
                                                @else
                                                    <span class="badge badge-kritis">Kritis</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <form action="{{ route('laporan.destroy', $laporan) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Hapus laporan ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-4">Belum ada laporan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
