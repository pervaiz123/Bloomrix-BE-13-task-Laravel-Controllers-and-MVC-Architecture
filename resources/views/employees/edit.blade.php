@extends('layouts.app')

@section('title', 'Edit Employee | '.config('app.name'))

@section('content')
    <div class="page-heading"><div><p class="eyebrow">Employees</p><h1>Edit employee</h1></div></div>
    @include('employees.form', ['formAction' => route('employees.update', $employee), 'formMethod' => 'PUT'])
@endsection
