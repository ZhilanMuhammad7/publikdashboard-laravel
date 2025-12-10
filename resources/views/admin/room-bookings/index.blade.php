@extends('layouts.admin')

@section('content')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Ruangan Rapat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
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

        .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 500;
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

        .room-badge {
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

        .table-responsive {
            border-radius: 0 0 12px 12px;
        }

        .filter-container {
            background-color: white;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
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
        <!-- Pemesanan Aktif -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">
                    <i class="fas fa-calendar-alt me-2"></i>Pemesanan Ruangan Rapat
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.room-bookings.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Pemesanan
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ruangan</th>
                                <th>Judul Kegiatan</th>
                                <th>Konsumsi</th>
                                <th>Pemesan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="room-badge" style="background-color: {{ $booking->room->color }}">
                                        <i class="fas fa-door-open me-1"></i>{{ $booking->room->name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $booking->title }}</div>
                                    <div class="text-muted small mt-1">
                                        <div><i class="fas fa-list me-1"></i>Kebutuhan: {{ $booking->kebutuhan ?? '-' }}
                                        </div>
                                        <div><i class="fas fa-building me-1"></i>Bidang: {{ $booking->bidang ?? '-' }}
                                        </div>
                                        <div><i class="fas fa-users me-1"></i>Jumlah:
                                            {{ $booking->jumlah_orang ?? '-' }} orang
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">{{ $booking->consumption }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle text-muted me-2"></i>
                                        <span>{{ $booking->booked_by }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $booking->start_time->format('d/m/Y') }}</div>
                                    <div class="text-muted small">{{ $booking->start_time->format('l') }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $booking->start_time->format('H:i') }} -
                                        {{ $booking->end_time->format('H:i') }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $booking->end_time->diffInHours($booking->start_time) }} jam
                                    </div>
                                </td>
                                <td>
                                    @if($booking->status == 'approved')
                                    <span class="status-badge bg-success bg-opacity-10 text-success">
                                        <i class="fas fa-check-circle me-1"></i>Disetujui
                                    </span>
                                    @elseif($booking->status == 'rejected')
                                    <span class="status-badge bg-danger bg-opacity-10 text-danger">
                                        <i class="fas fa-times-circle me-1"></i>Ditolak
                                    </span>
                                    @else
                                    <span class="status-badge bg-warning bg-opacity-10 text-warning">
                                        <i class="fas fa-clock me-1"></i>Menunggu
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        @if($booking->status == 'pending')
                                        <form action="{{ route('admin.room-bookings.approve', $booking) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-success" title="Setujui"
                                                onclick="return confirm('Setujui peminjaman ruangan ini?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.room-bookings.reject', $booking) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-danger" title="Tolak"
                                                onclick="return confirm('Tolak peminjaman ruangan ini?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <a href="{{ route('admin.room-bookings.edit', $booking) }}"
                                            class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.room-bookings.destroy', $booking) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times"></i>
                                        <h5 class="mt-2">Tidak ada data pemesanan</h5>
                                        <p class="text-muted">Belum ada pemesanan ruangan rapat yang dibuat.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($bookings->count() > 0)
                <div class="p-3 border-top">
                    {{ $bookings->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">
                    <i class="fas fa-history me-2"></i>Riwayat Peminjaman (Approved)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ruangan</th>
                                <th>Judul Kegiatan</th>
                                <th>Konsumsi</th>
                                <th>Pemesan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Durasi</th>
                                <th>aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $booking)
                            <tr>
                                <td>
                                    <span class="room-badge" style="background-color: {{ $booking->room->color }}">
                                        <i class="fas fa-door-open me-1"></i>{{ $booking->room->name }}
                                    </span>
                                </td>
                                <td>{{ $booking->title }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span>{{ $booking->consumption }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle text-muted me-2"></i>
                                        <span>{{ $booking->booked_by }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $booking->start_time->format('d/m/Y') }}</div>
                                    <div class="text-muted small">{{ $booking->start_time->format('l') }}</div>
                                </td>
                                <td>{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}
                                </td>
                                <td>
                                    <span class="text-muted">{{ $booking->end_time->diffInHours($booking->start_time) }}
                                        jam</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.room-bookings.edit', $booking) }}"
                                            class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.room-bookings.destroy', $booking) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-history"></i>
                                        <h5 class="mt-2">Belum ada riwayat</h5>
                                        <p class="text-muted">Riwayat peminjaman yang telah disetujui akan muncul di
                                            sini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($history->count() > 0)
                <div class="p-3 border-top">
                    {{ $history->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
@endsection