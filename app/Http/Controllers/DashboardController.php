<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'employeeCount'   => Employee::count(),
            'departmentCount' => Department::count(),
            'departments'     => Department::withCount('employees')->orderByDesc('employees_count')->take(5)->get(),
            'recentEmployees' => Employee::with('department')->latest()->take(5)->get(),
        ]);
    }
}
