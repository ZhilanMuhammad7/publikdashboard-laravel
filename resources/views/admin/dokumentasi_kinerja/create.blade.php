@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                {{-- 🔥 GANTI JUDUL --}}
                <h5>Tambah Dokumentasi Kinerja</h5>
            </div>
            <div class="card-body">
                {{-- 🔥 GANTI ROUTE STORE --}}
                <form action="{{ route('admin.dokumentasi_kinerjas.store') }}" method="POST"
                    enctype="multipart/form-data">
                    {{-- 🔥 GANTI VIEW INCLUDE --}}
                    @include('admin.dokumentasi_kinerja._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection