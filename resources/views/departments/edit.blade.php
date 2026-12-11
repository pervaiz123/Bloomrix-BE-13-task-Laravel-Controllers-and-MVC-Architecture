@extends('layouts.app')

@section('title', 'Edit Department | '.config('app.name'))

@section('content')
    <div class="page-heading"><div><p class="eyebrow">Departments</p><h1>Edit department</h1></div></div>
    @include('departments.form', ['formAction' => route('departments.update', $department), 'formMethod' => 'PUT'])
@endsection
