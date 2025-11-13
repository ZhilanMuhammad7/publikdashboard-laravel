@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Edit Info Tambahan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.additional-infos.update', $additionalInfo->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.additional-infos._form', ['additionalInfo' => $additionalInfo])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection