# BE13 Routes

All routes are registered through Laravel resource controllers in `routes/web.php`.

## Employees

| Method | URI | Route name | Controller action |
|---|---|---|---|
| GET | `/employees` | `employees.index` | `EmployeeController@index` |
| GET | `/employees/create` | `employees.create` | `EmployeeController@create` |
| POST | `/employees` | `employees.store` | `EmployeeController@store` |
| GET | `/employees/{employee}` | `employees.show` | `EmployeeController@show` |
| GET | `/employees/{employee}/edit` | `employees.edit` | `EmployeeController@edit` |
| PUT/PATCH | `/employees/{employee}` | `employees.update` | `EmployeeController@update` |
| DELETE | `/employees/{employee}` | `employees.destroy` | `EmployeeController@destroy` |

## Departments

| Method | URI | Route name | Controller action |
|---|---|---|---|
| GET | `/departments` | `departments.index` | `DepartmentController@index` |
| GET | `/departments/create` | `departments.create` | `DepartmentController@create` |
| POST | `/departments` | `departments.store` | `DepartmentController@store` |
| GET | `/departments/{department}` | `departments.show` | `DepartmentController@show` |
| GET | `/departments/{department}/edit` | `departments.edit` | `DepartmentController@edit` |
| PUT/PATCH | `/departments/{department}` | `departments.update` | `DepartmentController@update` |
| DELETE | `/departments/{department}` | `departments.destroy` | `DepartmentController@destroy` |

## Request handling

- Form requests validate incoming employee and department data.
- Laravel implicit route model binding resolves `{employee}` and `{department}` to Eloquent models.
- Successful create, update, and delete operations redirect to the relevant resource page with a success flash message.
- Validation errors redirect back and are displayed in the shared layout.
- A department with employees cannot be deleted; the department service returns a user-facing error message.
- Controller actions delegate database operations to the relevant service classes.

## Inspect routes

```cmd
php artisan route:list
```
