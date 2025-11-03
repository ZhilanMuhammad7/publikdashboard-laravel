@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Ruang Dokumentasi</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.documentation-rooms.update', $room->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama_ruang" class="form-label">Nama Ruang</label>
                        <input type="text" class="form-control @error('nama_ruang') is-invalid @enderror" 
                               id="nama_ruang" name="nama_ruang" value="{{ old('nama_ruang', $room->nama_ruang) }}" required>
                        @error('nama_ruang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $room->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gambar_url" class="form-label">URL Gambar</label>
                        <input type="url" class="form-control @error('gambar_url') is-invalid @enderror" 
                               id="gambar_url" name="gambar_url" value="{{ old('gambar_url', $room->gambar_url) }}" required>
                        <small class="form-text text-muted">
                            Masukkan URL gambar (contoh: https://example.com/image.jpg)
                        </small>
                        @error('gambar_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="mt-2">
                            <img src="{{ $room->gambar_url }}" alt="{{ $room->nama_ruang }}" 
                                 style="width: 100px; height: 75px; object-fit: cover; border-radius: 4px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="urutan" class="form-label">Urutan Tampil</label>
                        <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                               id="urutan" name="urutan" value="{{ old('urutan', $room->urutan) }}" min="0" required>
                        @error('urutan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="aktif" name="aktif" 
                                   value="1" {{ old('aktif', $room->aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif">
                                Tampilkan di dashboard
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('admin.documentation-rooms.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection