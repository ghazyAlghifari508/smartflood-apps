@extends('layouts.main')

@section('title', 'Detail Laporan')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">
                <i class="fas fa-eye"></i> Detail Laporan #{{ $laporan->id }}
            </h2>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Pembuat Laporan</h6>
                        <p class="h5">{{ $laporan->user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Lokasi</h6>
                        <p class="h5">{{ $laporan->lokasiSensor->nama_lokasi }}</p>
                        <small class="text-muted">{{ $laporan->lokasiSensor->kecamatan }}</small>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Ketinggian Air</h6>
                        <p class="h5">{{ $laporan->ketinggian_air }} cm</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status Risiko</h6>
                        <p>
                            <span class="badge badge-{{ $laporan->status_risiko }} p-2">
                                {{ ucfirst($laporan->status_risiko) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted">Deskripsi</h6>
                    <p>{{ $laporan->deskripsi }}</p>
                </div>

                @if($laporan->foto_bukti)
                    <hr>
                    <div class="mb-3">
                        <h6 class="text-muted">Foto Bukti</h6>
                        @if(in_array(pathinfo($laporan->foto_bukti, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                            <img src="{{ asset('storage/' . $laporan->foto_bukti) }}" class="img-fluid" style="max-height: 400px;">
                        @else
                            <a href="{{ asset('storage/' . $laporan->foto_bukti) }}" target="_blank" class="btn btn-primary">
                                <i class="fas fa-file-pdf"></i> Unduh File
                            </a>
                        @endif
                    </div>
                @endif

                <hr>

                <div class="text-muted">
                    <small>Dibuat: {{ $laporan->created_at->format('d-m-Y H:i') }}</small>
                    @if($laporan->updated_at != $laporan->created_at)
                        <br>
                        <small>Terakhir diperbarui: {{ $laporan->updated_at->format('d-m-Y H:i') }}</small>
                    @endif
                </div>
            </div>

            @if(Auth::user()->isAdmin() || Auth::user()->id === $laporan->user_id)
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger" id="deleteBtn">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

@if(Auth::user()->isAdmin() || Auth::user()->id === $laporan->user_id)
    <script>
    document.getElementById('deleteBtn').addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            fetch('{{ route("laporan.destroy", $laporan) }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = '{{ route("laporan.index") }}';
                } else {
                    alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                }
            })
            .catch(error => {
                alert('Error: ' + error);
            });
        }
    });
    </script>
@endif

@endsection
