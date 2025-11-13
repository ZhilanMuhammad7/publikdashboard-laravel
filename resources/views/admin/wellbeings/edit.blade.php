@extends('layouts.admin') @section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Edit Info Wellbeing</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.wellbeings.update', $wellbeing->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.wellbeings._form', ['wellbeing' => $wellbeing])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection