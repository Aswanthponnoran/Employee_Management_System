@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Departments</h1>
    <a href="{{ route('departments.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add department</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('departments.index') }}" class="row g-2">
            <div class="col-md-9">
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search departments">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill"><i class="bi bi-search"></i> Search</button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Clear</a>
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
                    <th>Name</th>
                    <th>Description</th>
                    <th class="text-center">Employees</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td class="text-muted">{{ $department->description ?: '—' }}</td>
                        <td class="text-center">
                            <a href="{{ route('employees.index', ['department_id' => $department->id]) }}" class="badge text-bg-primary rounded-pill text-decoration-none">{{ $department->employees_count }}</a>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('departments.destroy', $department) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this department?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" @disabled($department->employees_count > 0)><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($departments->hasPages())
        <div class="card-footer bg-white">{{ $departments->links() }}</div>
    @endif
</div>
@endsection
