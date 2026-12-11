@extends('layouts.app')

@section('title', 'Employee Details | '.config('app.name'))

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">Employees</p><h1>{{ $employee->name }}</h1></div>
        <a class="button" href="{{ route('employees.edit', $employee) }}">Edit employee</a>
    </div>

    <section class="panel details-panel">
        <dl class="details-list">
            <div><dt>Name</dt><dd>{{ $employee->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $employee->email }}</dd></div>
            <div><dt>Department</dt><dd>{{ $employee->department->name }}</dd></div>
            <div><dt>Created</dt><dd>{{ $employee->created_at->format('d M Y, H:i') }}</dd></div>
        </dl>
        <a class="text-link" href="{{ route('employees.index') }}">Back to employees</a>
    </section>
@endsection
