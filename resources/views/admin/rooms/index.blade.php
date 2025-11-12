@extends('layouts.admin')
<!-- GANTI INI SESUAI LAYOUT ADMIN LO -->

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Manajemen Status Ruangan</h1>
    <p class="mb-4">
        Di sini Anda dapat mengubah status ruangan (Tersedia, Tutup, atau Perbaikan)
        yang akan tampil di Dashboard.
    </p>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Ruangan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Ruangan</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th width="30%">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                        <tr>
                            <td><strong>{{ $room->name }}</strong></td>
                            <td>{{ $room->location ?? '-' }}</td>
                            <td>{{ $room->capacity ?? '-' }} Orang</td>
                            <td>
                                <!-- Ini form kecil buat ganti status -->
                                <form action="{{ route('admin.rooms.updateStatus', $room->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="input-group">
                                        <select class="form-select" name="status">
                                            <option value="available"
                                                {{ $room->status == 'available' ? 'selected' : '' }}>
                                                Tersedia (Available)
                                            </option>
                                            <option value="closed" {{ $room->status == 'closed' ? 'selected' : '' }}>
                                                Tutup (Closed)
                                            </option>
                                            <option value="maintenance"
                                                {{ $room->status == 'maintenance' ? 'selected' : '' }}>
                                                Perbaikan (Maintenance)
                                            </option>
                                        </select>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data ruangan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection