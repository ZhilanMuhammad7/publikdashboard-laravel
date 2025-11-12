@extends('layouts.admin') @section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pengaturan Statistik Dashboard</h1>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Kelola Angka Statistik</h6>
        </div>
        <div class="card-body">
            <p>Di sini Anda dapat mengganti angka statistik di dashboard secara manual.</p>
            <ul>
                <li>Jika <strong class="text-success">Aktifkan Manual</strong> dicentang, angka yang akan tampil adalah
                    angka dari kolom <strong>Nilai Manual</strong>.</li>
                <li>Jika tidak dicentang, angka akan diambil otomatis dari sistem (data asli).</li>
            </ul>

            <form action="{{ route('admin.statistics.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Statistik</th>
                                <th class="text-center" width="15%">Aktifkan Manual?</th>
                                <th width="30%">Nilai Manual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($settings as $stat)
                            <tr>
                                <td>
                                    <strong>{{ $stat->label }}</strong>
                                    <input type="hidden" name="stats[{{ $stat->key }}][label]"
                                        value="{{ $stat->label }}">
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            id="check-{{ $stat->key }}" name="stats[{{ $stat->key }}][active]"
                                            {{ $stat->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="stats[{{ $stat->key }}][value]"
                                        value="{{ $stat->override_value }}" placeholder="Contoh: 50+ atau 100">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection