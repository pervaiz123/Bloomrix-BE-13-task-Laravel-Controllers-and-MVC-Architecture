<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CompanyManagementCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_resource_pages_display_employee_and_department_data(): void
    {
        $department = Department::query()->create(['name' => 'Engineering']);
        $employee = Employee::query()->create([
            'name' => 'Amina Shah',
            'email' => 'amina@example.test',
            'department_id' => $department->id,
        ]);

        $this->get(route('employees.index'))->assertOk()->assertSee('Amina Shah')->assertSee('Engineering');
        $this->get(route('employees.create'))->assertOk()->assertSee('Employee name');
        $this->get(route('employees.show', $employee))->assertOk()->assertSee('amina@example.test');
        $this->get(route('employees.edit', $employee))->assertOk()->assertSee('Amina Shah');
    }

    public function test_employee_can_be_created_with_a_department(): void
    {
        $department = Department::query()->create(['name' => 'Engineering']);

        $response = $this->post(route('employees.store'), [
            'name' => 'Bilal Ahmed',
            'email' => 'bilal@example.test',
            'department_id' => $department->id,
        ]);

        $response->assertRedirect(route('employees.index'))
            ->assertSessionHas('success', 'Employee created successfully.');

        $this->assertDatabaseHas('employees', [
            'name' => 'Bilal Ahmed',
            'email' => 'bilal@example.test',
            'department_id' => $department->id,
        ]);
    }

    public function test_employee_update_and_delete_work(): void
    {
        $department = Department::query()->create(['name' => 'Engineering']);
        $employee = Employee::query()->create([
            'name' => 'Old Name',
            'email' => 'old@example.test',
            'department_id' => $department->id,
        ]);

        $this->put(route('employees.update', $employee), [
            'name' => 'Updated Name',
            'email' => 'updated@example.test',
            'department_id' => $department->id,
        ])->assertRedirect(route('employees.show', $employee))
            ->assertSessionHas('success', 'Employee updated successfully.');

        $this->assertDatabaseHas('employees', ['id' => $employee->id, 'name' => 'Updated Name']);

        $this->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('success', 'Employee deleted successfully.');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_employee_validation_rejects_invalid_input(): void
    {
        $this->from(route('employees.create'))
            ->post(route('employees.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'department_id' => 999,
            ])
            ->assertRedirect(route('employees.create'))
            ->assertSessionHasErrors(['name', 'email', 'department_id']);
    }

    public function test_department_resource_pages_and_crud_work(): void
    {
        $this->get(route('departments.index'))->assertOk();
        $this->get(route('departments.create'))->assertOk()->assertSee('Department name');

        $this->post(route('departments.store'), [
            'name' => 'Human Resources',
            'description' => 'People operations',
        ])->assertRedirect(route('departments.index'))
            ->assertSessionHas('success', 'Department created successfully.');

        $department = Department::query()->where('name', 'Human Resources')->firstOrFail();

        $this->get(route('departments.show', $department))->assertOk()->assertSee('People operations');
        $this->get(route('departments.edit', $department))->assertOk()->assertSee('Human Resources');

        $this->put(route('departments.update', $department), [
            'name' => 'People Operations',
            'description' => 'Updated description',
        ])->assertRedirect(route('departments.show', $department))
            ->assertSessionHas('success', 'Department updated successfully.');

        $this->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('success', 'Department deleted successfully.');

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_department_with_assigned_employees_cannot_be_deleted(): void
    {
        $department = Department::query()->create(['name' => 'Engineering']);
        Employee::query()->create([
            'name' => 'Amina Shah',
            'email' => 'amina@example.test',
            'department_id' => $department->id,
        ]);

        $this->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }
}
