@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                {{-- 🔥 GANTI JUDUL --}}
                <h5>Edit Dokumentasi Kinerja</h5>
            </div>
            <div class="card-body">
                {{-- 🔥 GANTI ROUTE UPDATE dan VARIABEL --}}
                <form action="{{ route('admin.dokumentasi_kinerjas.update', $dokumentasi_kinerja->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @method('PUT')
                    {{-- 🔥 GANTI VIEW INCLUDE dan VARIABEL --}}
                    @include('admin.dokumentasi_kinerja._form', ['dokumentasi_kinerja' => $dokumentasi_kinerja])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection