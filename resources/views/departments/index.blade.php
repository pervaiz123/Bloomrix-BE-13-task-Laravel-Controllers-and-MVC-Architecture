@extends('layouts.app')

@section('title', 'Departments | '.config('app.name'))

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">Company management</p><h1>Departments</h1><p class="muted">Manage company departments.</p></div>
        <a class="button" href="{{ route('departments.create') }}">Add department</a>
    </div>

    <section class="panel">
        @if ($departments->isEmpty())
            <div class="empty-state"><h2>No departments yet</h2><p>Create a department before adding employees.</p><a class="button" href="{{ route('departments.create') }}">Add department</a></div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Department</th><th>Description</th><th>Employees</th><th>Actions</th></tr></thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>{{ $department->name }}</td>
                                <td>{{ $department->description ?: '—' }}</td>
                                <td>{{ $department->employees_count }}</td>
                                <td class="actions">
                                    <a href="{{ route('departments.show', $department) }}">View</a>
                                    <a href="{{ route('departments.edit', $department) }}">Edit</a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Delete this department?')">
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
