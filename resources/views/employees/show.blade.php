@extends('layouts.app')

@section('title', $employee->name)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $employee->name }}</li>
    </ol>
</nav>

<div class="card">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                @if ($employee->photo_url)
                    <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" class="img-fluid rounded-circle border" style="width: 160px; height: 160px; object-fit: cover;">
                @else
                    <div class="avatar-placeholder mx-auto" style="width: 160px; height: 160px; font-size: 3.5rem;">{{ strtoupper(mb_substr($employee->name, 0, 1)) }}</div>
                @endif
                <h1 class="h4 mt-3 mb-1">{{ $employee->name }}</h1>
                <span class="badge text-bg-primary">{{ $employee->department->name }}</span>
            </div>
            <div class="col-md-9">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                    <dd class="col-sm-8"><a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Phone Number</dt>
                    <dd class="col-sm-8">{{ $employee->phone }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Date of Birth</dt>
                    <dd class="col-sm-8">{{ $employee->date_of_birth->format('d M Y') }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Age</dt>
                    <dd class="col-sm-8">{{ $employee->age }} years</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Gender</dt>
                    <dd class="col-sm-8">{{ \App\Models\Employee::GENDERS[$employee->gender] ?? ucfirst($employee->gender) }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Department</dt>
                    <dd class="col-sm-8">{{ $employee->department->name }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Address</dt>
                    <dd class="col-sm-8">{!! nl2br(e($employee->address)) !!}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Added on</dt>
                    <dd class="col-sm-8">{{ $employee->created_at->format('d M Y, h:i A') }}</dd>
                </dl>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                          onsubmit="return confirm('Delete this employee? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary ms-auto">Back to list</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
