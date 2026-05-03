@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center"
                style="border-radius: 12px 12px 0 0; border-bottom: 1px solid #eaeaea; padding: 16px 24px;">
                <h5 class="mb-0 fw-bold" style="color: #15677b;">
                    <i class="fas fa-edit me-2"></i>Edit Peminjaman Kendaraan
                </h5>
                <span class="badge bg-light text-dark border">
                    ID: #{{ $vehicleReservation->id }}
                </span>
            </div>
            <div class="card-body p-4">

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"
                        style="border-radius: 10px; border-left: 4px solid #ef4444;">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.vehicle-reservations.update', $vehicleReservation->id) }}" method="POST"
                    id="vehicleBookingForm">
                    @csrf
                    @method('PUT')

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
                                            {{ old('vehicle_id', $vehicleReservation->vehicle_id) == $vehicle->id ? 'selected' : '' }}
                                            data-plate="{{ $vehicle->license_plate }}" data-type="{{ $vehicle->type }}">
                                            {{ $vehicle->name }} ({{ $vehicle->license_plate }})
                                        </option>
                                    @endforeach
                                    @if (!$vehicles->contains('id', $vehicleReservation->vehicle_id))
                                        <option value="{{ $vehicleReservation->vehicle_id }}" selected
                                            data-plate="{{ $vehicleReservation->vehicle->license_plate }}"
                                            data-type="{{ $vehicleReservation->vehicle->type }}">
                                            {{ $vehicleReservation->vehicle->name }}
                                            ({{ $vehicleReservation->vehicle->license_plate }}) - Saat ini
                                        </option>
                                    @endif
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
                                    value="{{ old('borrower_name', $vehicleReservation->borrower_name) }}" required
                                    autocomplete="off">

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
                                    required>{{ old('purpose', $vehicleReservation->purpose) }}</textarea>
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
                                    id="start_time" name="start_time"
                                    value="{{ old('start_time', \Carbon\Carbon::parse($vehicleReservation->start_time)->format('Y-m-d\TH:i')) }}"
                                    required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_time" class="form-label fw-medium">Estimasi Kembali (Selesai)</label>
                                <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror"
                                    id="end_time" name="end_time"
                                    value="{{ old('end_time', $vehicleReservation->end_time ? \Carbon\Carbon::parse($vehicleReservation->end_time)->format('Y-m-d\TH:i') : '') }}">
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <h6 class="fw-semibold mb-3 text-danger"><i class="fas fa-user-shield me-2"></i>Area Admin</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Status Persetujuan <span
                                        class="text-danger">*</span></label>
                                <select name="approval_status"
                                    class="form-select @error('approval_status') is-invalid @enderror" required>
                                    <option value="Menunggu"
                                        {{ old('approval_status', $vehicleReservation->approval_status) == 'Menunggu' ? 'selected' : '' }}>
                                        Pending (Menunggu)</option>
                                    <option value="Disetujui"
                                        {{ old('approval_status', $vehicleReservation->approval_status) == 'Disetujui' ? 'selected' : '' }}>
                                        Approved (Disetujui/Aktif)</option>
                                    <option value="Ditolak"
                                        {{ old('approval_status', $vehicleReservation->approval_status) == 'Ditolak' ? 'selected' : '' }}>
                                        Rejected (Ditolak)</option>
                                    <option value="Selesai"
                                        {{ old('approval_status', $vehicleReservation->approval_status) == 'Selesai' ? 'selected' : '' }}>
                                        Completed (Selesai/Dikembalikan)</option>
                                </select>
                                @error('approval_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Catatan Admin (Opsional)</label>
                                <textarea name="admin_notes" rows="2" class="form-control @error('admin_notes') is-invalid @enderror"
                                    placeholder="Alasan penolakan atau catatan kondisi...">{{ old('admin_notes', $vehicleReservation->admin_notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3" style="border-top: 1px solid #eaeaea;">
                        <a href="{{ route('admin.vehicle-reservations.index') }}" class="btn btn-light border me-2"
                            style="border-radius: 8px;">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4"
                            style="background-color: #15677b; border: none; border-radius: 8px;" id="submitBtn">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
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

                startTimeInput.addEventListener('change', function() {
                    if (this.value) {
                        const startTimeDate = new Date(this.value);
                        startTimeDate.setMinutes(startTimeDate.getMinutes() + 1); // Min 1 menit setelah start
                        const minEndTime = getLocalStringForInput(startTimeDate);

                        endTimeInput.setAttribute('min', minEndTime);

                        if (endTimeInput.value && endTimeInput.value < minEndTime) {
                            endTimeInput.setCustomValidity('Waktu kembali harus setelah waktu keluar');
                        } else {
                            endTimeInput.setCustomValidity('');
                        }
                    } else {
                        endTimeInput.removeAttribute('min');
                        endTimeInput.setCustomValidity('');
                    }
                });

                endTimeInput.addEventListener('change', function() {
                    if (startTimeInput.value) {
                        const startTimeDate = new Date(startTimeInput.value);
                        startTimeDate.setMinutes(startTimeDate.getMinutes() + 1);
                        const minEndTime = getLocalStringForInput(startTimeDate);

                        if (this.value && this.value < minEndTime) {
                            this.setCustomValidity('Waktu kembali harus setelah waktu keluar');
                        } else {
                            this.setCustomValidity('');
                        }
                    }
                });

                const form = document.getElementById('vehicleBookingForm');
                form.addEventListener('submit', function() {
                    const btn = document.getElementById('submitBtn');
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
                    setTimeout(() => btn.disabled = true, 10);
                });
            });
        </script>
    @endpush
@endsection
