@extends('layouts.admin')

@section('title', 'Add State')
@section('page-heading', 'Add New State')
@section('page-description', 'Add a new state to your location system')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.states.store') }}" method="POST">
            @include('admin.states._form')
        </form>

    </div>
</div>

@endsection