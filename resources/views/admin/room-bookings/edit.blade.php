@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Edit Pemesanan Ruangan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.room-bookings.update', $roomBooking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="room_id" class="form-label">Ruangan</label>
                    <select class="form-select @error('room_id') is-invalid @enderror" id="room_id" name="room_id"
                        required>
                        <option value="">Pilih Ruangan</option>
                        @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ $roomBooking->room_id == $room->id ? 'selected' : '' }}>
                            {{ $room->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('room_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="booked_by" class="form-label">Nama Pemesan</label>
                    <input type="text" class="form-control @error('booked_by') is-invalid @enderror" id="booked_by"
                        name="booked_by" value="{{ old('booked_by', $roomBooking->booked_by) }}" required>
                    @error('booked_by')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Kegiatan</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                        value="{{ old('title', $roomBooking->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Konsumsi</label>

                    @php
                    // Logika: Ambil dari old input jika ada (saat error validasi),
                    // jika tidak, ambil dari database dan pecah string jadi array.
                    $savedConsumption = $roomBooking->consumption ? explode(', ', $roomBooking->consumption) : [];
                    $currentConsumption = old('consumption', $savedConsumption);
                    @endphp

                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="consumption[]" value="Snack"
                                id="snack" {{ in_array('Snack', $currentConsumption) ? 'checked' : '' }}>
                            <label class="form-check-label" for="snack">
                                Snack
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="consumption[]" value="Makan Berat"
                                id="makan_berat" {{ in_array('Makan Berat', $currentConsumption) ? 'checked' : '' }}>
                            <label class="form-check-label" for="makan_berat">
                                Makan Berat
                            </label>
                        </div>
                    </div>
                    @error('consumption')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kebutuhan" class="form-label">Kebutuhan</label>
                            <input type="text" class="form-control @error('kebutuhan') is-invalid @enderror"
                                id="kebutuhan" name="kebutuhan" value="{{ old('kebutuhan', $roomBooking->kebutuhan) }}">
                            @error('kebutuhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bidang" class="form-label">Bidang</label>
                            <input type="text" class="form-control @error('bidang') is-invalid @enderror" id="bidang"
                                name="bidang" value="{{ old('bidang', $roomBooking->bidang) }}">
                            @error('bidang')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="jumlah_orang" class="form-label">Jumlah Orang</label>
                    <input type="number" min="1" class="form-control @error('jumlah_orang') is-invalid @enderror"
                        id="jumlah_orang" name="jumlah_orang"
                        value="{{ old('jumlah_orang', $roomBooking->jumlah_orang) }}">
                    @error('jumlah_orang')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3">{{ old('description', $roomBooking->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_time" class="form-label">Tanggal & Waktu Mulai</label>
                        <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror"
                            id="start_time" name="start_time"
                            value="{{ old('start_time', $roomBooking->start_time->format('Y-m-d\TH:i')) }}" required>
                        @error('start_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_time" class="form-label">Tanggal & Waktu Selesai</label>
                        <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror"
                            id="end_time" name="end_time"
                            value="{{ old('end_time', $roomBooking->end_time->format('Y-m-d\TH:i')) }}" required>
                        @error('end_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                        rows="2">{{ old('notes', $roomBooking->notes) }}</textarea>
                    @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Persetujuan</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status"
                        required>
                        <option value="pending" {{ $roomBooking->status == 'pending' ? 'selected' : '' }}>Pending
                        </option>
                        <option value="approved" {{ $roomBooking->status == 'approved' ? 'selected' : '' }}>Disetujui
                        </option>
                        <option value="rejected" {{ $roomBooking->status == 'rejected' ? 'selected' : '' }}>Ditolak
                        </option>
                        <option value="cancelled" {{ $roomBooking->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan
                        </option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        <strong>Pending:</strong> Menunggu persetujuan<br>
                        <strong>Disetujui:</strong> Peminjaman disetujui dan ruangan akan ditampilkan sebagai
                        terpakai<br>
                        <strong>Ditolak:</strong> Peminjaman ditolak<br>
                        <strong>Dibatalkan:</strong> Peminjaman dibatalkan oleh pemesan
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.room-bookings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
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

        // Fungsi buat update batasan Waktu Selesai
        function updateEndTimeMin() {
            if (startTimeInput.value) {
                // Set min Waktu Selesai jadi 1 menit setelah Waktu Mulai
                const startTimeDate = new Date(startTimeInput.value);
                startTimeDate.setMinutes(startTimeDate.getMinutes() + 1);

                const minEndTime = getLocalStringForInput(startTimeDate);
                endTimeInput.setAttribute('min', minEndTime);
            } else {
                endTimeInput.removeAttribute('min');
            }
        }

        // 1. Panggil pas halaman baru di-load, buat nyesuain sama data yg ada
        updateEndTimeMin();

        // 2. Tambahin listener kalo Waktu Mulai diubah
        startTimeInput.addEventListener('change', updateEndTimeMin);
    });
</script>
@endpush
@endsection