<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

final class DepartmentService
{
    public function all(): Collection
    {
        return Department::query()
            ->withCount('employees')
            ->orderBy('name')
            ->get();
    }

    public function options(): Collection
    {
        return Department::query()->orderBy('name')->get();
    }

    public function create(array $attributes): Department
    {
        return Department::query()->create($attributes);
    }

    public function update(Department $department, array $attributes): Department
    {
        $department->update($attributes);

        return $department->refresh();
    }

    public function delete(Department $department): bool
    {
        if ($department->employees()->exists()) {
            return false;
        }

        return (bool) $department->delete();
    }
}
