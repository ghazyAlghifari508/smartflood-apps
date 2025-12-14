@extends('layouts.main')

@section('title', 'Dashboard User - SmartFlood')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">Dashboard</h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Saya</h5>
                <a href="{{ route('laporan.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Buat Laporan
                </a>
            </div>
            <div class="card-body">
                @if($laporanUser->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Ketinggian Air (cm)</th>
                                    <th>Status Risiko</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanUser as $laporan)
                                    <tr>
                                        <td>{{ $laporan->created_at->format('d M Y H:i') }}</td>
                                        <td>{{ $laporan->lokasiSensor->nama_lokasi }}</td>
                                        <td><strong>{{ $laporan->ketinggian_air }} cm</strong></td>
                                        <td>
                                            @if($laporan->status_risiko == 'rendah')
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
                                            <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus laporan ini?')">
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
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Anda belum memiliki laporan. <a href="{{ route('laporan.create') }}">Buat laporan sekarang</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
