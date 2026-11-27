@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
        <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>

<div class="card">
    <div class="card-header bg-white"><h1 class="h5 mb-0">Edit Employee</h1></div>
    <div class="card-body">
        <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('employees._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
