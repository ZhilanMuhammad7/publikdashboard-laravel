@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Tambah Pemesanan Ruangan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.room-bookings.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="room_id" class="form-label">Ruangan</label>
                            <select class="form-select @error('room_id') is-invalid @enderror" id="room_id"
                                name="room_id" required>
                                <option value="">Pilih Ruangan</option>
                                @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }} - {{ $room->location }}
                                </option>
                                @endforeach
                            </select>
                            @error('room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="booked_by" class="form-label">Nama Pemesan</label>
                            <input type="text" class="form-control @error('booked_by') is-invalid @enderror"
                                id="booked_by" name="booked_by" value="{{ old('booked_by') }}" required>
                            @error('booked_by')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Kegiatan</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                        value="{{ old('title') }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label d-block">Konsumsi</label>
                    <div class="d-flex gap-3 mt-2">

                        <div class="form-check">
                            <input class="form-check-input @error('consumption') is-invalid @enderror" type="checkbox"
                                name="consumption[]" value="Snack" id="checkSnack"
                                {{ (is_array(old('consumption')) && in_array('Snack', old('consumption'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="checkSnack">
                                Snack
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input @error('consumption') is-invalid @enderror" type="checkbox"
                                name="consumption[]" value="Nasi" id="checkMakan"
                                {{ (is_array(old('consumption')) && in_array('Nasi', old('consumption'))) ? 'checked' : '' }}>
                            <label class="form-check-label" for="checkMakan">
                                Nasi
                            </label>
                        </div>
                    </div>

                    @error('consumption')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Centang salah satu atau keduanya jika diperlukan.</div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kebutuhan" class="form-label">Kebutuhan</label>
                            <input type="text" class="form-control @error('kebutuhan') is-invalid @enderror"
                                id="kebutuhan" name="kebutuhan" value="{{ old('kebutuhan') }}">
                            @error('kebutuhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bidang" class="form-label">Bidang</label>
                            <input type="text" class="form-control @error('bidang') is-invalid @enderror" id="bidang"
                                name="bidang" value="{{ old('bidang') }}">
                            @error('bidang')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="jumlah_orang" class="form-label">Jumlah Orang</label>
                    <input type="number" min="1" class="form-control @error('jumlah_orang') is-invalid @enderror"
                        id="jumlah_orang" name="jumlah_orang" value="{{ old('jumlah_orang') }}">
                    @error('jumlah_orang')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Tanggal & Waktu Mulai</label>
                            <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror"
                                id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_time" class="form-label">Tanggal & Waktu Selesai</label>
                            <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror"
                                id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                            @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                        rows="2">{{ old('notes') }}</textarea>
                    @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <input type="hidden" name="status" value="pending">

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.room-bookings.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');

        // Helper buat format tanggal ke YYYY-MM-DDTHH:mm
        function getLocalStringForInput(date) {
            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const day = date.getDate().toString().padStart(2, '0');
            const hours = date.getHours().toString().padStart(2, '0');
            const minutes = date.getMinutes().toString().padStart(2, '0');
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }

        // 1. Set minimal Waktu Mulai ke waktu SEKARANG
        const now = new Date();
        const minStartTime = getLocalStringForInput(now);
        startTimeInput.setAttribute('min', minStartTime);

        // 2. Bikin Waktu Selesai ngikutin Waktu Mulai
        startTimeInput.addEventListener('change', function() {
            if (this.value) {
                // Set min Waktu Selesai jadi 1 menit setelah Waktu Mulai
                const startTimeDate = new Date(this.value);
                // Tambah 1 menit
                startTimeDate.setMinutes(startTimeDate.getMinutes() + 1);

                const minEndTime = getLocalStringForInput(startTimeDate);
                endTimeInput.setAttribute('min', minEndTime);

                // Kalo Waktu Selesai yg dipilih jadi gak valid, reset
                if (endTimeInput.value && endTimeInput.value < minEndTime) {
                    endTimeInput.value = "";
                }
            } else {
                // Kalo Waktu Mulai kosong, hapus batasan Waktu Selesai
                endTimeInput.removeAttribute('min');
            }
        });

        // PENTING: Panggil sekali pas load,
        // kalo misal ada old() value dari validasi yg gagal
        if (startTimeInput.value) {
            startTimeInput.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection