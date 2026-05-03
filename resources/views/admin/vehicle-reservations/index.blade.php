@extends('layouts.admin')

@section('content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Peminjaman Kendaraan Operasional</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary-color: #3498db;
                --success-color: #2ecc71;
                --warning-color: #f39c12;
                --danger-color: #e74c3c;
                --info-color: #17a2b8;
                --secondary-color: #6c757d;
                --light-color: #f8f9fa;
                --dark-color: #343a40;
            }

            body {
                background-color: #f5f7fa;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .card {
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                border: none;
                margin-bottom: 24px;
            }

            .card-header {
                background-color: white;
                border-bottom: 1px solid #eaeaea;
                border-radius: 12px 12px 0 0 !important;
                padding: 16px 24px;
            }

            .table th {
                border-top: none;
                font-weight: 600;
                color: #495057;
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                padding: 16px 12px;
                background-color: #f8f9fa;
            }

            .table td {
                padding: 16px 12px;
                vertical-align: middle;
            }

            .table-hover tbody tr:hover {
                background-color: rgba(52, 152, 219, 0.05);
            }

            .btn {
                border-radius: 8px;
                font-weight: 500;
                padding: 8px 16px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                color: white;
            }

            .btn-outline-success {
                color: var(--success-color);
                border-color: var(--success-color);
            }

            .btn-outline-success:hover {
                background-color: var(--success-color);
                color: white;
            }

            .btn-outline-danger {
                color: var(--danger-color);
                border-color: var(--danger-color);
            }

            .btn-outline-danger:hover {
                background-color: var(--danger-color);
                color: white;
            }

            .btn-outline-primary {
                color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-color);
                color: white;
            }

            .btn-outline-info {
                color: var(--info-color);
                border-color: var(--info-color);
            }

            .btn-outline-info:hover {
                background-color: var(--info-color);
                color: white;
            }

            .btn-group .btn {
                border-radius: 6px;
            }

            .alert {
                border-radius: 10px;
                border: none;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            }

            .pagination .page-link {
                border-radius: 8px;
                margin: 0 4px;
                border: none;
                color: var(--primary-color);
            }

            .pagination .page-item.active .page-link {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            .status-badge {
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .vehicle-badge {
                background-color: var(--dark-color);
                color: white;
                padding: 6px 12px;
                border-radius: 6px;
                font-size: 0.75rem;
                font-weight: 500;
            }

            .empty-state {
                padding: 40px 20px;
                text-align: center;
                color: #6c757d;
            }

            .empty-state i {
                font-size: 48px;
                margin-bottom: 16px;
                color: #dee2e6;
            }

            .section-title {
                font-weight: 600;
                color: #2c3e50;
                margin-bottom: 0;
            }

            @media (max-width: 768px) {
                .btn-group {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 4px;
                }

                .btn-group .btn {
                    flex: 1;
                    min-width: 40px;
                    justify-content: center;
                }

                .table-responsive {
                    font-size: 0.875rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="container-fluid py-4">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="section-title">
                        <i class="fas fa-car-side me-2"></i>Pengajuan & Riwayat Kendaraan
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.vehicle-reservations.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Pinjam Kendaraan
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kendaraan</th>
                                    <th>Tujuan / Keperluan</th>
                                    <th>Peminjam</th>
                                    <th>Waktu Keluar</th>
                                    <th>Estimasi Kembali</th>
                                    <th>Status</th>
                                    <th width="180">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $reservation)
                                    <tr>
                                        <td>
                                            <span class="vehicle-badge">
                                                <i
                                                    class="fas {{ $reservation->vehicle->type == 'Motorcycle' ? 'fa-motorcycle' : 'fa-car' }} me-1"></i>
                                                {{ $reservation->vehicle->license_plate ?? '-' }}
                                            </span>
                                            {{-- Nama kendaraan aku comment sementara jilancik --}}
                                            {{-- <div class="text-muted small mt-1">
                                                {{ $reservation->vehicle->name ?? 'Dihapus' }}</div> --}}
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ Str::limit($reservation->purpose, 40) }}</div>
                                            @if ($reservation->admin_notes)
                                                <div class="text-danger small mt-1"><i
                                                        class="fas fa-info-circle me-1"></i>Catatan:
                                                    {{ $reservation->admin_notes }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle text-muted me-2"></i>
                                                <span>{{ $reservation->borrower_name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-medium">
                                                {{ \Carbon\Carbon::parse($reservation->start_time)->format('d/m/Y') }}</div>
                                            <div class="text-muted small">
                                                {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}</div>
                                        </td>
                                        <td>
                                            @if ($reservation->end_time)
                                                <div class="fw-medium">
                                                    {{ \Carbon\Carbon::parse($reservation->end_time)->format('d/m/Y') }}
                                                </div>
                                                <div class="text-muted small">
                                                    {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                                </div>
                                            @else
                                                <span class="text-muted small fst-italic">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reservation->approval_status == 'Selesai')
                                                <span class="status-badge bg-secondary bg-opacity-10 text-secondary">
                                                    <i class="fas fa-check-double me-1"></i>Selesai
                                                </span>
                                            @elseif($reservation->approval_status == 'Ditolak')
                                                <span class="status-badge bg-danger bg-opacity-10 text-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Ditolak
                                                </span>
                                            @else
                                                <span class="status-badge bg-warning bg-opacity-10 text-warning">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                @if ($reservation->approval_status == 'Pending')
                                                    <form
                                                        action="{{ route('admin.vehicle-reservations.approve', $reservation) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-outline-success"
                                                            title="Setujui"
                                                            onclick="return confirm('Setujui peminjaman ini?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.vehicle-reservations.reject', $reservation) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="btn btn-outline-danger" title="Tolak"
                                                            onclick="return confirm('Tolak peminjaman ini?')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="{{ route('admin.vehicle-reservations.edit', $reservation) }}"
                                                    class="btn btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                {{-- Button delete aku comment sementara jilancik --}}
                                                {{-- <form action="{{ route('admin.vehicle-reservations.destroy', $reservation) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Hapus"
                                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <i class="fas fa-clipboard-list"></i>
                                                <h5 class="mt-2">Tidak ada data pengajuan</h5>
                                                <p class="text-muted">Belum ada pengajuan peminjaman kendaraan operasional.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($reservations->count() > 0)
                        <div class="p-3 border-top">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-primary" style="border-width: 2px;">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary bg-opacity-10">
                    <h5 class="section-title text-primary">
                        <i class="fas fa-route me-2"></i>Kendaraan Sedang Dipinjam (Aktif)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kendaraan</th>
                                    <th>Tujuan</th>
                                    <th>Peminjam</th>
                                    <th>Waktu Keluar</th>
                                    <th>Estimasi Kembali</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $booking)
                                    <tr>
                                        <td>
                                            <span class="vehicle-badge bg-primary">
                                                <i
                                                    class="fas {{ $booking->vehicle->type == 'Motorcycle' ? 'fa-motorcycle' : 'fa-car' }} me-1"></i>
                                                {{ $booking->vehicle->license_plate ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($booking->purpose, 30) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle text-primary me-2"></i>
                                                <span>{{ $booking->borrower_name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($booking->start_time)->format('d/m/y H:i') }}</td>
                                        <td>
                                            @if ($booking->end_time)
                                                {{ \Carbon\Carbon::parse($booking->end_time)->format('d/m/y H:i') }}
                                            @else
                                                <span class="text-muted fst-italic">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <form action="{{ route('admin.vehicle-reservations.complete', $booking) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="btn btn-outline-info"
                                                        title="Tandai Selesai / Dikembalikan"
                                                        onclick="return confirm('Apakah kendaraan sudah kembali ke pool?')">
                                                        <i class="fas fa-check-double me-1"></i> Selesai
                                                    </button>
                                                </form>

                                                <a href="{{ route('admin.vehicle-reservations.edit', $booking) }}"
                                                    class="btn btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state py-4">
                                                <i class="fas fa-parking text-muted"></i>
                                                <h6 class="mt-2 text-muted">Semua kendaraan tersedia</h6>
                                                <p class="text-muted small">Tidak ada kendaraan operasional yang sedang
                                                    keluar.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($history->count() > 0)
                        <div class="p-3 border-top">
                            {{ $history->appends(['history_page' => $history->currentPage()])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
@endsection
