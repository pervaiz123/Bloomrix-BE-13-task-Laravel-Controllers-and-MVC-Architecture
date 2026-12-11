@extends('layouts.app')

@section('title', 'Department Details | '.config('app.name'))

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">Departments</p><h1>{{ $department->name }}</h1></div>
        <a class="button" href="{{ route('departments.edit', $department) }}">Edit department</a>
    </div>

    <section class="panel details-panel">
        <dl class="details-list">
            <div><dt>Name</dt><dd>{{ $department->name }}</dd></div>
            <div><dt>Description</dt><dd>{{ $department->description ?: '—' }}</dd></div>
            <div><dt>Employees</dt><dd>{{ $department->employees->count() }}</dd></div>
        </dl>
        <h2>Assigned employees</h2>
        @if ($department->employees->isEmpty())
            <p class="muted">No employees are assigned to this department.</p>
        @else
            <ul class="simple-list">
                @foreach ($department->employees as $employee)
                    <li><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a> <span class="muted">{{ $employee->email }}</span></li>
                @endforeach
            </ul>
        @endif
        <a class="text-link" href="{{ route('departments.index') }}">Back to departments</a>
    </section>
@endsection
