@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Employees</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add employee</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="search" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by name, email, phone or department">
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-select">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill"><i class="bi bi-search"></i> Search</button>
                @if ($search !== '' || $departmentId)
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone Number</th>
                    <th>Age</th>
                    <th>Date of Birth</th>
                    <th>Department</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td class="text-muted">{{ $employees->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($employee->photo_url)
                                    <img src="{{ $employee->photo_url }}" alt="" class="avatar">
                                @else
                                    <span class="avatar-placeholder">{{ strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $employee->name }}</div>
                                    <div class="small text-muted">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->phone }}</td>
                        <td>{{ $employee->age }}</td>
                        <td>{{ $employee->date_of_birth->format('d M Y') }}</td>
                        <td><span class="badge text-bg-light">{{ $employee->department->name }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="d-inline"
                                  onsubmit="return confirm('Delete {{ addslashes($employee->name) }}? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            @if ($search !== '' || $departmentId)
                                No employees match your search.
                            @else
                                No employees yet. <a href="{{ route('employees.create') }}">Add the first one</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($employees->hasPages() || $employees->total() > 0)
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="small text-muted">Showing {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }}</span>
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
