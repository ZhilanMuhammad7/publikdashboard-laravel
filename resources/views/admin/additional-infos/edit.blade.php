@extends('layouts.admin')
<!-- GANTI SESUAI LAYOUT ADMIN LO -->

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Info Tambahan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <!-- PENTING: enctype buat upload file -->
            <form action="{{ route('admin.additional-infos.update', $additionalInfo->id) }}" method="POST"
                enctype="multipart/form-data">
                @method('PUT')

                @include('admin.additional-infos._form', ['info' => $additionalInfo])

            </form>
        </div>
    </div>
</div>
@endsection