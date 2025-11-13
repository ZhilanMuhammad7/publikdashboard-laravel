@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Info Tambahan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.additional-infos.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.additional-infos._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection