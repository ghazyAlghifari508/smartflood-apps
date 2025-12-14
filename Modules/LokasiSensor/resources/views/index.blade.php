@extends('layouts.main')

@section('title', 'Data Lokasi Sensor')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-map-marker-alt"></i> Data Lokasi Sensor
        </h2>

        <button type="button" class="btn btn-primary mb-3" id="btnTambahLokasi">
            <i class="fas fa-plus"></i> Tambah Lokasi Sensor
        </button>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="lokasiTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lokasi</th>
                            <th>Kecamatan</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="lokasiBody">
                        @foreach($lokasi_sensors as $lokasi)
                            <tr class="lokasi-row-{{ $lokasi->id }}">
                                <td>#{{ $lokasi->id }}</td>
                                <td>{{ $lokasi->nama_lokasi }}</td>
                                <td>{{ $lokasi->kecamatan }}</td>
                                <td>{{ Str::limit($lokasi->deskripsi, 50) }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info btn-view-lokasi" 
                                            data-id="{{ $lokasi->id }}" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning btn-edit-lokasi" 
                                            data-id="{{ $lokasi->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete-lokasi" 
                                            data-id="{{ $lokasi->id }}" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Lokasi -->
<div class="modal fade" id="lokasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lokasiModalTitle">Tambah Lokasi Sensor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="lokasiForm">
                @csrf
                <input type="hidden" id="lokasiId" name="id">
                <input type="hidden" id="lokasiMethod" name="_method" value="POST">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_lokasi" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lokasi" name="nama_lokasi" required>
                    </div>

                    <div class="mb-3">
                        <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kecamatan" name="kecamatan" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitLokasiBtn">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail -->
<div class="modal fade" id="viewLokasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Lokasi Sensor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewLokasiBody">
                <!-- Konten akan diisi oleh AJAX -->
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
const modal = new bootstrap.Modal(document.getElementById('lokasiModal'));
const viewModal = new bootstrap.Modal(document.getElementById('viewLokasiModal'));

// Tambah Lokasi
document.getElementById('btnTambahLokasi').addEventListener('click', function() {
    document.getElementById('lokasiForm').reset();
    document.getElementById('lokasiId').value = '';
    document.getElementById('lokasiMethod').value = 'POST';
    document.getElementById('lokasiModalTitle').innerText = 'Tambah Lokasi Sensor';
    modal.show();
});

// Edit Lokasi
document.querySelectorAll('.btn-edit-lokasi').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        fetch(`/lokasi/${id}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('lokasiId').value = data.id;
            document.getElementById('nama_lokasi').value = data.nama_lokasi;
            document.getElementById('kecamatan').value = data.kecamatan;
            document.getElementById('deskripsi').value = data.deskripsi;
            document.getElementById('lokasiMethod').value = 'PUT';
            document.getElementById('lokasiModalTitle').innerText = 'Edit Lokasi Sensor';
            modal.show();
        });
    });
});

// View Lokasi
document.querySelectorAll('.btn-view-lokasi').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        fetch(`/lokasi/${id}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const html = `
                <div class="mb-3">
                    <strong>Nama Lokasi:</strong> ${data.nama_lokasi}
                </div>
                <div class="mb-3">
                    <strong>Kecamatan:</strong> ${data.kecamatan}
                </div>
                <div class="mb-3">
                    <strong>Deskripsi:</strong>
                    <p>${data.deskripsi}</p>
                </div>
                <div class="text-muted">
                    <small>Dibuat: ${new Date(data.created_at).toLocaleDateString('id-ID')}</small>
                </div>
            `;
            document.getElementById('viewLokasiBody').innerHTML = html;
            viewModal.show();
        });
    });
});

// Delete Lokasi
document.querySelectorAll('.btn-delete-lokasi').forEach(button => {
    button.addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin menghapus lokasi ini?')) {
            const id = this.getAttribute('data-id');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            fetch(`/lokasi/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelector('.lokasi-row-' + id).remove();
                    alert(data.message);
                }
            });
        }
    });
});

// Submit Form
document.getElementById('lokasiForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('lokasiId').value;
    const method = document.getElementById('lokasiMethod').value;
    const url = id ? `/lokasi/${id}` : '/lokasi';
    
    const formData = new FormData(this);
    const submitBtn = document.getElementById('submitLokasiBtn');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    
    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            modal.hide();
            location.reload();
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

