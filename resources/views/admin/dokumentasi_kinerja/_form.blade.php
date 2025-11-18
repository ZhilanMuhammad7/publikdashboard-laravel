@csrf
<div class="mb-3">
    <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
        value="{{ old('title', $dokumentasi_kinerja->title ?? '') }}" required>
    @error('title')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
        rows="3" required>{{ old('description', $dokumentasi_kinerja->description ?? '') }}</textarea>
    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="link_url" class="form-label">URL (Link)</label>
    <input type="url" class="form-control @error('link_url') is-invalid @enderror" id="link_url" name="link_url"
        value="{{ old('link_url', $dokumentasi_kinerja->link_url ?? '') }}"
        placeholder="Contoh: https://pln.co.id/promo">
    <small class="form-text text-muted">Opsional. Biarkan kosong jika tidak ada link.</small>
    @error('link_url')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<hr>

@if (isset($dokumentasi_kinerja) && $dokumentasi_kinerja->images->isNotEmpty())
<div class="mb-3">
    <label class="form-label">Gambar Saat Ini:</label>
    <p class="small text-muted mb-2">Centang gambar untuk menghapusnya saat "Simpan".</p>
    <div class="row g-2">
        @foreach($dokumentasi_kinerja->images as $image)
        <div class="col-auto">
            <div class="position-relative">
                <img src="{{ $image->image_url }}" alt="Image" class="img-thumbnail"
                    style="width: 150px; height: 100px; object-fit: cover;">

                <input class="form-check-input position-absolute top-0 end-0 m-1" type="checkbox" name="delete_images[]"
                    value="{{ $image->id }}" id="delete_image_{{ $image->id }}"
                    style="background-color: rgba(255,255,255,0.7);">
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
<div class="mb-3">
    <label for="images" class="form-label">
        @if (isset($dokumentasi_kinerja))
        Tambah Gambar Baru
        @else
        Upload Gambar <span class="text-danger">*</span>
        @endif
    </label>
    <input type="file"
        class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" id="images"
        name="images[]" multiple accept="image/*" {{ isset($dokumentasi_kinerja) ? '' : 'required' }}>
    <small class="form-text text-muted">Bisa pilih lebih dari satu gambar.</small>

    @error('images')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @error('images.*')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3 form-check form-switch">
    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
        {{ old('is_active', $dokumentasi_kinerja->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktifkan (Tampilkan di Dashboard)</label>
</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-save"></i> Simpan
</button>
<a href="{{ route('admin.dokumentasi_kinerjas.index') }}" class="btn btn-secondary">Batal</a>