@csrf
<div class="mb-3">
    <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
        value="{{ old('title', $info->title ?? '') }}" required>
    @error('title')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
        rows="3" required>{{ old('description', $info->description ?? '') }}</textarea>
    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="link_url" class="form-label">URL (Link)</label>
    <input type="url" class="form-control @error('link_url') is-invalid @enderror" id="link_url" name="link_url"
        value="{{ old('link_url', $info->link_url ?? '') }}" placeholder="Contoh: https://pln.co.id/promo">
    <small class="form-text text-muted">Opsional. Biarkan kosong jika tidak ada link.</small>
    @error('link_url')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar <span class="text-danger">*</span></label>
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
        {{ isset($info) ? '' : 'required' }} accept="image/*">
    @if (isset($info) && $info->image_url)
    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
    <img src="{{ asset('storage/' . $info->image_url) }}" alt="{{ $info->title }}" class="img-thumbnail mt-2"
        width="200">
    @endif
    @error('image')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3 form-check form-switch">
    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
        {{ old('is_active', $info->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktifkan (Tampilkan di Dashboard)</label>
</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-save"></i> Simpan
</button>
<a href="{{ route('admin.additional-infos.index') }}" class="btn btn-secondary">Batal</a>