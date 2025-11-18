@extends('layouts.admin')
@section('content')
<div class="container-fluid">

    {{-- 🔥 GANTI JUDUL --}}
    <h1 class="h3 mb-2 text-gray-800">Dokumentasi Kinerja</h1>
    <p class="mb-4">Kelola dokumentasi kinerja yang akan muncul di halaman dashboard.</p>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            {{-- 🔥 GANTI ROUTE CREATE --}}
            <a href="{{ route('admin.dokumentasi_kinerjas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Dokumen Baru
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
                        @forelse ($infos as $info) <tr>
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
                                {{-- 🔥 GANTI ROUTE EDIT --}}
                                <a href="{{ route('admin.dokumentasi_kinerjas.edit', $info->id) }}"
                                    class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                {{-- 🔥 GANTI ROUTE DESTROY dan PESAN --}}
                                <form action="{{ route('admin.dokumentasi_kinerjas.destroy', $info->id) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin mau hapus dokumen ini?')">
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
                            <td colspan="5" class="text-center">Belum ada data dokumentasi kinerja.</td>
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