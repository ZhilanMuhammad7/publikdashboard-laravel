@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-white p-4"
                        style="border-radius: 16px 16px 0 0; border-bottom: 2px solid #f1f5f9;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold" style="color: #15677b;">
                                <i class="fas fa-edit me-2"></i>Edit Data Kendaraan
                            </h5>
                            <span class="badge bg-light text-dark border">
                                {{ $vehicle->license_plate }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('admin.vehicles.update', $vehicle->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Kendaraan *</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $vehicle->name) }}" placeholder="Cth: Toyota Hilux" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Plat Nomor *</label>
                                    <input type="text" name="license_plate"
                                        class="form-control @error('license_plate') is-invalid @enderror"
                                        value="{{ old('license_plate', $vehicle->license_plate) }}"
                                        placeholder="Cth: BM 1234 PLN" required>
                                    @error('license_plate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jenis Kendaraan *</label>
                                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                        <option value="Mobil" {{ old('type', $vehicle->type) == 'Mobil' ? 'selected' : '' }}>
                                            Mobil</option>
                                        <option value="Motor"
                                            {{ old('type', $vehicle->type) == 'Motor' ? 'selected' : '' }}>Motor
                                        </option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status Saat Ini *</label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror"
                                        required>
                                        <option value="Tersedia"
                                            {{ old('status', $vehicle->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia
                                            (Available)</option>
                                        <option value="Dipinjam"
                                            {{ old('status', $vehicle->status) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam
                                            (Borrowed)</option>
                                        <option value="Maintenance"
                                            {{ old('status', $vehicle->status) == 'Maintenance' ? 'selected' : '' }}>
                                            Perbaikan (Maintenance)</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Hati-hati mengubah status jika kendaraan
                                        sedang dalam masa peminjaman aktif.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Keterangan Tambahan</label>
                                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Catatan kondisi kendaraan, tahun pembuatan, dll (Opsional)">{{ old('notes', $vehicle->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between pt-3 border-top">
                                <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary"
                                    style="background-color: #15677b; border: none;">
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
