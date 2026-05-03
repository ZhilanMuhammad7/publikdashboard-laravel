@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center p-4"
                style="border-radius: 16px 16px 0 0; border-bottom: 2px solid #f1f5f9;">
                <h5 class="mb-0 fw-bold" style="color: #15677b;">
                    <i class="fas fa-car me-2"></i>Data Kendaraan
                </h5>
                <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary"
                    style="background-color: #15677b; border: none;">
                    <i class="fas fa-plus me-2"></i>Tambah Kendaraan
                </a>
            </div>

            <div class="card-body p-0">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Nama Kendaraan</th>
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicles as $vehicle)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $vehicle->name }}</td>
                                    <td><span class="badge bg-dark fs-6">{{ $vehicle->license_plate }}</span></td>
                                    <td>
                                        @if ($vehicle->type == 'Mobil')
                                            <i class="fas fa-car text-primary me-2"></i> Mobil
                                        @else
                                            <i class="fas fa-motorcycle text-warning me-2"></i> Motor
                                        @endif
                                    </td>
                                    <td>
                                        @if ($vehicle->status == 'Tersedia')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2"><i
                                                    class="fas fa-check-circle me-1"></i> Tersedia</span>
                                        @elseif($vehicle->status == 'Dipinjam')
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2"><i
                                                    class="fas fa-route me-1"></i> Dipinjam</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2"><i
                                                    class="fas fa-tools me-1"></i> Maintenance</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($vehicle->notes, 30) ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.vehicles.edit', $vehicle->id) }}"
                                                class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            {{-- Button delete aku comment sementara jilancik --}}
                                            {{-- <form action="{{ route('admin.vehicles.destroy', $vehicle->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus"
                                                    onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form> --}}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-car-crash fs-1 mb-3 text-light"></i>
                                        <h5>Belum ada data kendaraan</h5>
                                        <p>Silakan klik tombol "Tambah Kendaraan" untuk memasukkan data baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($vehicles->hasPages())
                    <div class="p-3 border-top">
                        {{ $vehicles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
