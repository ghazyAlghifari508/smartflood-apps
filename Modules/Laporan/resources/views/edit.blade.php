@extends('layouts.main')

@section('title', 'Edit Laporan')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2 class="page-title mb-4">
            <i class="fas fa-edit"></i> Edit Laporan #{{ $laporan->id }}
        </h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data" id="laporanForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="lokasi_sensor_id" class="form-label">Lokasi Sensor <span class="text-danger">*</span></label>
                        <select class="form-control @error('lokasi_sensor_id') is-invalid @enderror" 
                                id="lokasi_sensor_id" name="lokasi_sensor_id" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($lokasi_sensors as $lokasi)
                                <option value="{{ $lokasi->id }}" 
                                        {{ old('lokasi_sensor_id', $laporan->lokasi_sensor_id) == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }} - {{ $lokasi->kecamatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_sensor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ketinggian_air" class="form-label">Ketinggian Air (cm) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('ketinggian_air') is-invalid @enderror" 
                               id="ketinggian_air" name="ketinggian_air" 
                               value="{{ old('ketinggian_air', $laporan->ketinggian_air) }}" 
                               min="0" max="500" required>
                        @error('ketinggian_air')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status_risiko" class="form-label">Status Risiko <span class="text-danger">*</span></label>
                        <select class="form-control @error('status_risiko') is-invalid @enderror" 
                                id="status_risiko" name="status_risiko" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="rendah" {{ old('status_risiko', $laporan->status_risiko) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="sedang" {{ old('status_risiko', $laporan->status_risiko) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="tinggi" {{ old('status_risiko', $laporan->status_risiko) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        </select>
                        @error('status_risiko')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto_bukti" class="form-label">Foto Bukti (JPG, PNG, PDF - Max 2MB)</label>
                        
                        @if($laporan->foto_bukti)
                            <div class="mb-2">
                                <strong>File Saat Ini:</strong>
                                <br>
                                @if(in_array(pathinfo($laporan->foto_bukti, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                    <img src="{{ asset('storage/' . $laporan->foto_bukti) }}" class="img-thumbnail" style="max-height: 150px;">
                                @else
                                    <a href="{{ asset('storage/' . $laporan->foto_bukti) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file-pdf"></i> Lihat File
                                    </a>
                                @endif
                            </div>
                        @endif
                        
                        <input type="file" class="form-control @error('foto_bukti') is-invalid @enderror" 
                               id="foto_bukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file</small>
                        @error('foto_bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Perbarui Laporan
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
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
document.getElementById('laporanForm').addEventListener('submit', function(e) {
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
            alert('Laporan berhasil diperbarui!');
            window.location.href = '{{ route("laporan.index") }}';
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
