@extends('layouts.app')

@section('title', 'Employees | '.config('app.name'))

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Company management</p>
            <h1>Employees</h1>
            <p class="muted">Manage employee records and their departments.</p>
        </div>
        <a class="button" href="{{ route('employees.create') }}">Add employee</a>
    </div>

    <section class="panel">
        @if ($employees->isEmpty())
            <div class="empty-state">
                <h2>No employees yet</h2>
                <p>Add an employee to get started.</p>
                <a class="button" href="{{ route('employees.create') }}">Add employee</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->department->name }}</td>
                                <td class="actions">
                                    <a href="{{ route('employees.show', $employee) }}">View</a>
                                    <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-button danger-text" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
