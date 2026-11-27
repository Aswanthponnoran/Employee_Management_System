<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search       = trim((string) $request->query('search', ''));
        $departmentId = $request->query('department_id');

        $employees = Employee::with('department')
            ->search($search)
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees'    => $employees,
            'departments'  => Department::orderBy('name')->get(),
            'search'       => $search,
            'departmentId' => $departmentId,
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'employee'    => new Employee(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    public function show(Employee $employee): View
    {
        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee'    => $employee,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ($request->hasFile('photo')) {
            $this->deletePhoto($employee);
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($employee);
            $data['photo'] = null;
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->deletePhoto($employee);
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    private function deletePhoto(Employee $employee): void
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
    }
}
