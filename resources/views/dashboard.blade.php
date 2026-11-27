@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <i class="bi bi-person-badge fs-1 text-primary me-3"></i>
            <div>
                <div class="text-muted small">Total employees</div>
                <div class="fs-3 fw-semibold">{{ $employeeCount }}</div>
            </div>
            <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Add employee</a>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <i class="bi bi-diagram-3 fs-1 text-success me-3"></i>
            <div>
                <div class="text-muted small">Departments</div>
                <div class="fs-3 fw-semibold">{{ $departmentCount }}</div>
            </div>
            <a href="{{ route('departments.create') }}" class="btn btn-success btn-sm ms-auto"><i class="bi bi-plus-lg"></i> Add department</a>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Recently added employees</div>
            <ul class="list-group list-group-flush">
                @forelse ($recentEmployees as $employee)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('employees.show', $employee) }}" class="text-decoration-none">{{ $employee->name }}</a>
                        <span class="badge text-bg-light">{{ $employee->department->name }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No employees yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Largest departments</div>
            <ul class="list-group list-group-flush">
                @forelse ($departments as $department)
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="{{ route('employees.index', ['department_id' => $department->id]) }}" class="text-decoration-none">{{ $department->name }}</a>
                        <span class="badge text-bg-primary rounded-pill">{{ $department->employees_count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No departments yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
