@extends('layouts.main')

@section('title', 'Edit Lokasi Sensor')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2 class="page-title mb-4">
            <i class="fas fa-edit"></i> Edit Lokasi Sensor
        </h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('lokasi.update', $lokasi_sensor) }}" method="POST" id="lokasiForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_lokasi" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_lokasi') is-invalid @enderror" 
                               id="nama_lokasi" name="nama_lokasi" 
                               value="{{ old('nama_lokasi', $lokasi_sensor->nama_lokasi) }}" required>
                        @error('nama_lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" 
                               id="kecamatan" name="kecamatan" 
                               value="{{ old('kecamatan', $lokasi_sensor->kecamatan) }}" required>
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $lokasi_sensor->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Perbarui Lokasi
                        </button>
                        <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
document.getElementById('lokasiForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Lokasi sensor berhasil diperbarui!');
            window.location.href = '{{ route("lokasi.index") }}';
        } else {
            alert('Error: ' + (data.message || 'Terjadi kesalahan'));
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        alert('Error: ' + error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
@endsection
