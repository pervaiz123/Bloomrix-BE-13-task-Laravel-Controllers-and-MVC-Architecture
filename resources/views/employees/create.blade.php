@extends('layouts.app')

@section('title', 'Add Employee | '.config('app.name'))

@section('content')
    <div class="page-heading"><div><p class="eyebrow">Employees</p><h1>Add employee</h1></div></div>
    @include('employees.form', ['formAction' => route('employees.store'), 'formMethod' => 'POST'])
@endsection
