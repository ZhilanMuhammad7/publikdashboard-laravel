@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center"
                        style="border-radius: 16px 16px 0 0; border-bottom: 2px solid #f1f5f9;">
                        <h5 class="mb-0 fw-bold" style="color: #15677b;">
                            <i class="fas fa-file-invoice me-2"></i>Detail Peminjaman Kendaraan
                        </h5>
                        <span
                            class="badge 
                        @if ($vehicleReservation->approval_status == 'Disetujui') bg-success
                        @elseif($vehicleReservation->approval_status == 'Ditolak') bg-danger
                        @elseif($vehicleReservation->approval_status == 'Selesai') bg-secondary
                        @else bg-warning text-dark @endif fs-6 px-3 py-2">
                            {{ $vehicleReservation->approval_status }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-sm-4 text-muted fw-semibold">Nama Peminjam</div>
                            <div class="col-sm-8 fw-bold fs-5">{{ $vehicleReservation->borrower_name }}</div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-sm-4 text-muted fw-semibold">Kendaraan</div>
                            <div class="col-sm-8">
                                <div class="fw-bold">{{ $vehicleReservation->vehicle->name ?? 'Kendaraan Tidak Ditemukan' }}
                                </div>
                                <div class="text-primary">{{ $vehicleReservation->vehicle->license_plate ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-sm-4 text-muted fw-semibold">Tujuan / Keperluan</div>
                            <div class="col-sm-8">{{ $vehicleReservation->purpose }}</div>
                        </div>

                        <div class="row mb-4 p-3 bg-light rounded-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="text-muted small fw-semibold mb-1">Waktu Keluar</div>
                                <div class="fw-bold text-dark"><i
                                        class="fas fa-calendar-alt me-2 text-primary"></i>{{ \Carbon\Carbon::parse($vehicleReservation->start_time)->format('l, d M Y H:i') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small fw-semibold mb-1">Estimasi Kembali</div>
                                @if ($vehicleReservation->end_time)
                                    <div class="fw-bold text-dark"><i
                                            class="fas fa-calendar-check me-2 text-success"></i>{{ \Carbon\Carbon::parse($vehicleReservation->end_time)->format('l, d M Y H:i') }}
                                    </div>
                                @else
                                    <div class="fst-italic text-muted">Belum ditentukan</div>
                                @endif
                            </div>
                        </div>

                        @if ($vehicleReservation->admin_notes)
                            <div class="row mb-3 mt-4">
                                <div class="col-sm-12">
                                    <div class="alert alert-info border-0 shadow-sm">
                                        <h6 class="alert-heading fw-bold"><i class="fas fa-info-circle me-2"></i>Catatan
                                            Admin</h6>
                                        <hr>
                                        <p class="mb-0">{{ $vehicleReservation->admin_notes }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('admin.vehicle-reservations.index') }}"
                                class="btn btn-outline-secondary me-2">Kembali</a>
                            <a href="{{ route('admin.vehicle-reservations.edit', $vehicleReservation->id) }}"
                                class="btn btn-primary" style="background-color: #15677b; border: none;">
                                <i class="fas fa-edit me-2"></i>Edit Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
