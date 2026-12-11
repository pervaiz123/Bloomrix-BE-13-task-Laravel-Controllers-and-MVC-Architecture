<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\DepartmentService;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class EmployeeController extends Controller
{
    public function __construct(
        private readonly EmployeeService $employees,
        private readonly DepartmentService $departments,
    ) {
    }

    public function index(): View
    {
        return view('employees.index', [
            'employees' => $this->employees->all(),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'employee' => new Employee(),
            'departments' => $this->departments->options(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->employees->create($request->validated());

        return to_route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): View
    {
        return view('employees.show', [
            'employee' => $employee->load('department'),
        ]);
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => $this->departments->options(),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employees->update($employee, $request->validated());

        return to_route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->employees->delete($employee);

        return to_route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
