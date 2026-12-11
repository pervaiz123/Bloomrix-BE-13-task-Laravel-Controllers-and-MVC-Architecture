<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class DepartmentController extends Controller
{
    public function __construct(private readonly DepartmentService $departments)
    {
    }

    public function index(): View
    {
        return view('departments.index', [
            'departments' => $this->departments->all(),
        ]);
    }

    public function create(): View
    {
        return view('departments.create', [
            'department' => new Department(),
        ]);
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $this->departments->create($request->validated());

        return to_route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        return view('departments.show', [
            'department' => $department->load('employees'),
        ]);
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', [
            'department' => $department,
        ]);
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $this->departments->update($department, $request->validated());

        return to_route('departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if (! $this->departments->delete($department)) {
            return to_route('departments.index')
                ->with('error', 'This department cannot be deleted while employees are assigned to it.');
        }

        return to_route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
