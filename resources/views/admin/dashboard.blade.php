@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Dashboard</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Pengumuman</h6>
                                        <h2 class="mb-0">{{ \App\Models\Pengumuman::count() }}</h2>
                                    </div>
                                    <i class="fas fa-bullhorn fa-3x opacity-50"></i>
                                </div>
                                <a href="{{ route('admin.pengumuman.index') }}" class="text-white d-block mt-3">Lihat
                                    Detail <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">Total Rapat</h6>
                                        <h2 class="mb-0">{{ \App\Models\RoomBooking::count() }}</h2>
                                    </div>
                                    <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                                </div>
                                <a href="{{ route('admin.room-bookings.index') }}" class="text-white d-block mt-3">Lihat
                                    Detail
                                    <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Pengumuman Terbaru</h6>
                                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-sm btn-primary">Lihat
                                    Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Judul</th>
                                                <th>Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\Pengumuman::orderBy('tanggal', 'desc')->take(5)->get()
                                            as $pengumuman)
                                            <tr>
                                                <td>{{ $pengumuman->judul }}</td>
                                                <td>{{ $pengumuman->tanggal->format('d/m/Y') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="2" class="text-center">Tidak ada pengumuman</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Rapat Mendatang</h6>
                                <a href="{{ route('admin.room-bookings.index') }}" class="btn btn-sm btn-primary">Lihat
                                    Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Kegiatan</th>
                                                <th>Waktu Mulai</th>
                                                <th>Lokasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(\App\Models\RoomBooking::with('room')->upcoming()->active()->orderBy('start_time',
                                            'asc')->take(5)->get() as $booking)
                                            <tr>
                                                <td>{{ $booking->title }}</td>
                                                <td>{{ $booking->start_time->format('d/m/Y H:i') }}</td>
                                                <td>{{ $booking->room->name ?? '-' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Tidak ada rapat mendatang</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection