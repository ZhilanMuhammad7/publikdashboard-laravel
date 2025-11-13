@extends('layouts.admin')
<!-- GANTI SESUAI LAYOUT ADMIN LO -->

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Info Tambahan</h1>
    <p class="mb-4">Kelola info tambahan yang akan muncul di halaman dashboard.</p>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="{{ route('admin.additional-infos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Info Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">Gambar</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($infos as $info)
                        <tr>
                            <td>
                                @if($info->images->isNotEmpty())
                                <img src="{{ $info->images->first()->image_url }}" alt="{{ $info->title }}" width="100"
                                    class="img-thumbnail" style="object-fit: cover; height: 75px;">
                                @else
                                <img src="https://placehold.co/100x75/eee/ccc?text=No+Img" alt="No Image" width="100"
                                    class="img-thumbnail">
                                @endif
                            </td>
                            <td>{{ $info->title }}</td>
                            <td>{{ Str::limit($info->description, 100) }}</td>
                            <td>
                                @if ($info->is_active)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Non-Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.additional-infos.edit', $info->id) }}"
                                    class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form action="{{ route('admin.additional-infos.destroy', $info->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin mau hapus info ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $infos->links() }}
            </div>
        </div>
    </div>
</div>
@endsection