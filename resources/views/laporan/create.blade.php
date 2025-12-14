@includeIf('laporan::create')
                        <select class="form-select @error('status_risiko') is-invalid @enderror" 
                                id="status_risiko" name="status_risiko" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="rendah" @if(old('status_risiko') == 'rendah') selected @endif>Rendah</option>
                            <option value="sedang" @if(old('status_risiko') == 'sedang') selected @endif>Sedang</option>
                            <option value="tinggi" @if(old('status_risiko') == 'tinggi') selected @endif>Tinggi</option>
                            <option value="kritis" @if(old('status_risiko') == 'kritis') selected @endif>Kritis</option>
                        </select>
                        @error('status_risiko')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Laporan</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto_bukti" class="form-label">Upload Foto/File Bukti (JPG, PNG, PDF - Max 2MB)</label>
                        <input type="file" class="form-control @error('foto_bukti') is-invalid @enderror" 
                               id="foto_bukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.pdf">
                        @error('foto_bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Laporan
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
