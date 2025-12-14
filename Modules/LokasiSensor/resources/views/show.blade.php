@extends('layouts.main')

@section('title', 'Detail Lokasi Sensor')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">
                <i class="fas fa-eye"></i> Detail Lokasi Sensor
            </h2>
            <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Nama Lokasi</h6>
                    <p class="h5">{{ $lokasi_sensor->nama_lokasi }}</p>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted">Kecamatan</h6>
                    <p class="h5">{{ $lokasi_sensor->kecamatan }}</p>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted">Deskripsi</h6>
                    <p>{{ $lokasi_sensor->deskripsi }}</p>
                </div>

                <hr>

                <div class="text-muted">
                    <small>Dibuat: {{ $lokasi_sensor->created_at->format('d-m-Y H:i') }}</small>
                    @if($lokasi_sensor->updated_at != $lokasi_sensor->created_at)
                        <br>
                        <small>Terakhir diperbarui: {{ $lokasi_sensor->updated_at->format('d-m-Y H:i') }}</small>
                    @endif
                </div>
            </div>

            <div class="card-footer d-flex gap-2">
                <a href="{{ route('lokasi.edit', $lokasi_sensor) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <button type="button" class="btn btn-danger" id="deleteBtn">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('deleteBtn').addEventListener('click', function() {
    if (confirm('Apakah Anda yakin ingin menghapus lokasi sensor ini?')) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        fetch('{{ route("lokasi.destroy", $lokasi_sensor) }}', {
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
                window.location.href = '{{ route("lokasi.index") }}';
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

@endsection
