@extends('layouts.app')

@section('title', 'Add Department | '.config('app.name'))

@section('content')
    <div class="page-heading"><div><p class="eyebrow">Departments</p><h1>Add department</h1></div></div>
    @include('departments.form', ['formAction' => route('departments.store'), 'formMethod' => 'POST'])
@endsection
