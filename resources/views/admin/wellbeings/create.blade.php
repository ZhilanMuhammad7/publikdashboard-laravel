@extends('layouts.admin') @section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Info Wellbeing</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.wellbeings.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.wellbeings._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection