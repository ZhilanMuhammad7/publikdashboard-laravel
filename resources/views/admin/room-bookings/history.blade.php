@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Riwayat Peminjaman (Disetujui)</h5>
            <a href="{{ route('admin.room-bookings.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Lihat Antrian/Non-Approved
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Judul Kegiatan</th>
                            <th>Pemesan</th>
                            <th>Kebutuhan</th>
                            <th>Bidang</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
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
                                <td>{{ $booking->title }}</td>
                                <td>{{ $booking->booked_by }}</td>
                                <td>{{ $booking->kebutuhan ?? '-' }}</td>
                                <td>{{ $booking->bidang ?? '-' }}</td>
                                <td>{{ $booking->jumlah_orang ?? '-' }}</td>
                                <td>{{ $booking->start_time->format('d/m/Y') }}</td>
                                <td>{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada riwayat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection


