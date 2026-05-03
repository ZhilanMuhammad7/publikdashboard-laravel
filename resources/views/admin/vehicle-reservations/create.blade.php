@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white"
                style="border-radius: 12px 12px 0 0; border-bottom: 1px solid #eaeaea; padding: 16px 24px;">
                <h5 class="mb-0 fw-bold" style="color: #15677b;">
                    <i class="fas fa-car-side me-2"></i>Tambah Peminjaman Kendaraan
                </h5>
            </div>
            <div class="card-body p-4">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert"
                        style="border-radius: 10px; border-left: 4px solid #10b981;">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.vehicle-reservations.store') }}" method="POST" id="vehicleBookingForm">
                    @csrf

                    <h6 class="fw-semibold mb-3" style="color: #475569;"><i class="fas fa-key me-2"></i>Pilihan Kendaraan
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="vehicle_id" class="form-label fw-medium">Kendaraan Operasional <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('vehicle_id') is-invalid @enderror" id="vehicle_id"
                                    name="vehicle_id" required>
                                    <option value="">-- Pilih Kendaraan Tersedia --</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}"
                                            {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                            data-plate="{{ $vehicle->license_plate }}" data-type="{{ $vehicle->type }}">
                                            {{ $vehicle->name }} ({{ $vehicle->license_plate }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="p-3 bg-light rounded" id="vehiclePreview"
                                style="display: none; border-left: 4px solid #179fb7;">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <span class="text-muted small">Jenis Kendaraan:</span><br>
                                        <span class="fw-bold" id="vehicleTypePreview">-</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted small">Plat Nomor:</span><br>
                                        <span class="fw-bold text-primary" id="vehiclePlatePreview">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <h6 class="fw-semibold mb-3" style="color: #475569;"><i class="fas fa-user-tie me-2"></i>Detail Peminjam
                        & Tujuan</h6>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="borrower_name" class="form-label fw-medium">Nama Peminjam <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('borrower_name') is-invalid @enderror"
                                    id="borrower_name" name="borrower_name" list="borrowerList"
                                    value="{{ old('borrower_name') }}"
                                    placeholder="Ketik nama untuk mencari dari riwayat..." required autocomplete="off">

                                <datalist id="borrowerList">
                                    @if (isset($borrowers))
                                        @foreach ($borrowers as $borrower)
                                            <option value="{{ $borrower->borrower_name }}">
                                        @endforeach
                                    @endif
                                </datalist>

                                @error('borrower_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="purpose" class="form-label fw-medium">Tujuan / Keperluan <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('purpose') is-invalid @enderror" id="purpose" name="purpose" rows="3"
                                    placeholder="Contoh: Pengecekan trafo di Gardu Induk..." required>{{ old('purpose') }}</textarea>
                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <h6 class="fw-semibold mb-3" style="color: #475569;"><i class="fas fa-clock me-2"></i>Waktu Peminjaman
                    </h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_time" class="form-label fw-medium">Waktu Keluar (Mulai) <span
                                        class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror"
                                    id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_time" class="form-label fw-medium">Estimasi Kembali (Selesai)</label>
                                <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror"
                                    id="end_time" name="end_time" value="{{ old('end_time') }}">
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Bisa dikosongkan jika belum pasti kapan kendaraan akan kembali.
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="approval_status" value="Menunggu">

                    <div class="d-flex justify-content-end mt-4 pt-3" style="border-top: 1px solid #eaeaea;">
                        <a href="{{ route('admin.vehicle-reservations.index') }}" class="btn btn-light border me-2"
                            style="border-radius: 8px;">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4"
                            style="background-color: #15677b; border: none; border-radius: 8px;" id="submitBtn">
                            <i class="fas fa-paper-plane me-2"></i> Ajukan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const vehicleSelect = document.getElementById('vehicle_id');
                const vehiclePreview = document.getElementById('vehiclePreview');
                const typePreview = document.getElementById('vehicleTypePreview');
                const platePreview = document.getElementById('vehiclePlatePreview');

                vehicleSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        const type = selectedOption.getAttribute('data-type');
                        const plate = selectedOption.getAttribute('data-plate');

                        typePreview.innerHTML = type === 'Mobil' ?
                            '<i class="fas fa-car text-secondary me-1"></i> Mobil' :
                            '<i class="fas fa-motorcycle text-secondary me-1"></i> Motor';
                        platePreview.textContent = plate;
                        vehiclePreview.style.display = 'block';
                    } else {
                        vehiclePreview.style.display = 'none';
                    }
                });

                if (vehicleSelect.value) {
                    vehicleSelect.dispatchEvent(new Event('change'));
                }

                const startTimeInput = document.getElementById('start_time');
                const endTimeInput = document.getElementById('end_time');

                function getLocalStringForInput(date) {
                    const year = date.getFullYear();
                    const month = (date.getMonth() + 1).toString().padStart(2, '0');
                    const day = date.getDate().toString().padStart(2, '0');
                    const hours = date.getHours().toString().padStart(2, '0');
                    const minutes = date.getMinutes().toString().padStart(2, '0');
                    return `${year}-${month}-${day}T${hours}:${minutes}`;
                }

                const now = new Date();
                const minStartTime = getLocalStringForInput(now);
                startTimeInput.setAttribute('min', minStartTime);

                startTimeInput.addEventListener('change', function() {
                    if (this.value) {
                        const startTimeDate = new Date(this.value);
                        startTimeDate.setMinutes(startTimeDate.getMinutes() + 1); // Min 1 menit setelah start
                        const minEndTime = getLocalStringForInput(startTimeDate);

                        endTimeInput.setAttribute('min', minEndTime);

                        if (endTimeInput.value && endTimeInput.value < minEndTime) {
                            endTimeInput.value = "";
                        }
                    } else {
                        endTimeInput.removeAttribute('min');
                    }
                });

                if (startTimeInput.value) {
                    startTimeInput.dispatchEvent(new Event('change'));
                }

                const form = document.getElementById('vehicleBookingForm');
                form.addEventListener('submit', function() {
                    const btn = document.getElementById('submitBtn');
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
                    btn.disabled = true;
                });
            });
        </script>
    @endpush
@endsection
