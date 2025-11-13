@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Manajemen Ruang Dokumentasi</h5>
                <a href="{{ route('admin.documentation-rooms.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Ruang
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Ruang</th>
                                <th>Deskripsi</th>
                                <th>Gambar</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rooms as $index => $room)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $room->nama_ruang }}</td>
                                <td>{{ Str::limit($room->deskripsi, 50) }}</td>
                                <td>
                                    @if($room->media_type == 'video')
                                    <video src="{{ $room->gambar_url }}"
                                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;" muted
                                        loop></video>
                                    @else
                                    <img src="{{ $room->gambar_url }}" alt="{{ $room->nama_ruang }}"
                                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    @endif
                                </td>
                                <td>{{ $room->urutan }}</td>
                                <td>
                                    <span class="badge {{ $room->aktif ? 'bg-success' : 'bg-danger' }}">
                                        {{ $room->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.documentation-rooms.edit', $room->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.documentation-rooms.destroy', $room->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data ruang dokumentasi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection