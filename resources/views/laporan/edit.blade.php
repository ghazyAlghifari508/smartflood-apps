@extends('layouts.main')

@section('title', 'Edit Laporan - SmartFlood')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        @includeIf('laporan::edit')
                                    Lihat File
                                </a>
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
                        <button type="submit" class="btn btn-primary">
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
