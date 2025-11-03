@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pemesanan Ruangan Rapat</h5>
            <div class="d-flex gap-2">

                <a href="{{ route('admin.room-bookings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Pemesanan
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Judul Kegiatan</th>
                            <th>Pemesan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="badge" style="background-color: {{ $booking->room->color }}">
                                        {{ $booking->room->name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $booking->title }}</div>
                                    <div class="text-muted small">
                                        Kebutuhan: {{ $booking->kebutuhan ?? '-' }} | Bidang: {{ $booking->bidang ?? '-' }} | Jumlah: {{ $booking->jumlah_orang ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $booking->booked_by }}</td>
                                <td>{{ $booking->start_time->format('d/m/Y') }}</td>
                                <td>{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : ($booking->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if($booking->status == 'pending')
                                            <form action="{{ route('admin.room-bookings.approve', $booking) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-success" title="Setujui" onclick="return confirm('Setujui peminjaman ruangan ini?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.room-bookings.reject', $booking) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-danger" title="Tolak" onclick="return confirm('Tolak peminjaman ruangan ini?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.room-bookings.edit', $booking) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.room-bookings.destroy', $booking) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pemesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $bookings->links() }}
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Riwayat Peminjaman (Approved)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Judul Kegiatan</th>
                            <th>Pemesan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $booking)
                            <tr>
                                <td>
                                    <span class="badge" style="background-color: {{ $booking->room->color }}">{{ $booking->room->name }}</span>
                                </td>
                                <td>{{ $booking->title }}</td>
                                <td>{{ $booking->booked_by }}</td>
                                <td>{{ $booking->start_time->format('d/m/Y') }}</td>
                                <td>{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada riwayat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection
