@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pengaturan Status</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                <form action="{{ route('admin.status.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="status_aplikasi" class="form-label">Status Aplikasi</label>
                        <select class="form-select @error('status_aplikasi') is-invalid @enderror" id="status_aplikasi" name="status_aplikasi" required>
                            <option value="online" {{ $status->status_aplikasi == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="maintenance" {{ $status->status_aplikasi == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status_aplikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="pesan_status" class="form-label">Pesan Status</label>
                        <textarea class="form-control @error('pesan_status') is-invalid @enderror" id="pesan_status" name="pesan_status" rows="3">{{ old('pesan_status', $status->pesan_status) }}</textarea>
                        <div class="form-text">Pesan ini akan ditampilkan ketika status aplikasi dalam mode maintenance.</div>
                        @error('pesan_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="info_tambahan" class="form-label">Informasi Tambahan</label>
                        <textarea class="form-control @error('info_tambahan') is-invalid @enderror" id="info_tambahan" name="info_tambahan" rows="3">{{ old('info_tambahan', $status->info_tambahan) }}</textarea>
                        <div class="form-text">Informasi tambahan yang akan ditampilkan di dashboard.</div>
                        @error('info_tambahan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection