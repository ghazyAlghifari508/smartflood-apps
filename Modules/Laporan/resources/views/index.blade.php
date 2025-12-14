@extends('layouts.main')

@section('title', 'Daftar Laporan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="page-title">
            <i class="fas fa-file-alt"></i> Daftar Laporan Banjir
        </h2>

        @if(Auth::user()->isUser())
            <a href="{{ route('laporan.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Buat Laporan Baru
            </a>
        @endif

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="laporanTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pembuat</th>
                            <th>Lokasi</th>
                            <th>Ketinggian Air (cm)</th>
                            <th>Status Risiko</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="laporanBody">
                        @foreach($laporans as $laporan)
                            <tr class="laporan-row-{{ $laporan->id }}">
                                <td>#{{ $laporan->id }}</td>
                                <td>{{ $laporan->user->name }}</td>
                                <td>{{ $laporan->lokasiSensor->nama_lokasi }}</td>
                                <td>{{ $laporan->ketinggian_air }}</td>
                                <td>
                                    <span class="badge badge-{{ $laporan->status_risiko }}">
                                        {{ ucfirst($laporan->status_risiko) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($laporan->deskripsi, 30) }}</td>
                                <td>{{ $laporan->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info btn-view-laporan" 
                                            data-id="{{ $laporan->id }}" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if(Auth::user()->isAdmin() || Auth::user()->id === $laporan->user_id)
                                        <a href="{{ route('laporan.edit', $laporan) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger btn-delete-laporan" 
                                                data-id="{{ $laporan->id }}" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $laporans->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- Modal untuk Lihat Laporan -->
<div class="modal fade" id="viewLaporanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewLaporanBody">
                <!-- Konten akan diisi oleh AJAX -->
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // View Laporan
    document.querySelectorAll('.btn-view-laporan').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            fetch(`/laporan/${id}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                const html = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Pembuat:</strong> ${data.user.name}
                        </div>
                        <div class="col-md-6">
                            <strong>Lokasi:</strong> ${data.lokasi_sensor.nama_lokasi}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Ketinggian Air:</strong> ${data.ketinggian_air} cm
                        </div>
                        <div class="col-md-6">
                            <strong>Status Risiko:</strong> 
                            <span class="badge badge-${data.status_risiko}">
                                ${data.status_risiko.charAt(0).toUpperCase() + data.status_risiko.slice(1)}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>Deskripsi:</strong>
                            <p>${data.deskripsi}</p>
                        </div>
                    </div>
                    ${data.foto_bukti ? `
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <strong>Foto Bukti:</strong>
                                <br>
                                <img src="/storage/${data.foto_bukti}" class="img-fluid" style="max-height: 400px;">
                            </div>
                        </div>
                    ` : ''}
                    <div class="row">
                        <div class="col-md-12">
                            <small class="text-muted">Dibuat: ${new Date(data.created_at).toLocaleDateString('id-ID')}</small>
                        </div>
                    </div>
                `;
                document.getElementById('viewLaporanBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('viewLaporanModal')).show();
            })
            .catch(error => {
                alert('Error: ' + error);
            });
        });
    });

    // Delete Laporan
    document.querySelectorAll('.btn-delete-laporan').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
                const id = this.getAttribute('data-id');
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                
                fetch(`/laporan/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector('.laporan-row-' + id).remove();
                        alert(data.message);
                        location.reload();
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
            }
        });
    });
});
</script>
@endsection
