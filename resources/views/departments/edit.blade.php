@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white"><h1 class="h5 mb-0">Edit Department</h1></div>
            <div class="card-body">
                <form method="POST" action="{{ route('departments.update', $department) }}">
                    @method('PUT')
                    @include('departments._form')
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
