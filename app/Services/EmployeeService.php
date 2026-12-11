<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

final class EmployeeService
{
    public function all(): Collection
    {
        return Employee::query()
            ->with('department')
            ->orderBy('name')
            ->get();
    }

    public function create(array $attributes): Employee
    {
        return Employee::query()->create($attributes);
    }

    public function update(Employee $employee, array $attributes): Employee
    {
        $employee->update($attributes);

        return $employee->refresh()->load('department');
    }

    public function delete(Employee $employee): void
    {
        $employee->delete();
    }
}
