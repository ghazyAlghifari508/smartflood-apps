@includeIf('laporan::index')
        <div class="card">
            <div class="card-body">
                @if($laporans->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    @if(auth()->user()->isAdmin())
                                        <th>Pelapor</th>
                                    @endif
                                    <th>Lokasi</th>
                                    <th>Ketinggian Air</th>
                                    <th>Status Risiko</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporans as $laporan)
                                    <tr>
                                        <td>{{ $laporan->created_at->format('d M Y H:i') }}</td>
                                        @if(auth()->user()->isAdmin())
                                            <td>{{ $laporan->user->name }}</td>
                                        @endif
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
                                            @if(auth()->user()->isUser() && auth()->user()->id == $laporan->user_id)
                                                <a href="{{ route('laporan.edit', $laporan) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                            @endif
                                            <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus laporan ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada laporan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $laporans->links() }}
                    </div>
                @else
                    <div class="alert alert-info text-center py-4">
                        <i class="fas fa-info-circle"></i> Belum ada laporan.
                        @if(auth()->user()->isUser())
                            <a href="{{ route('laporan.create') }}">Buat laporan sekarang</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
