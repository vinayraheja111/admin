@extends('layouts.admin')

@section('title', 'Edit State')
@section('page-heading', 'Edit State')
@section('page-description', 'Update state information')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.states.update', $state->id) }}" method="POST">
            @method('PUT')
            @include('admin.states._form')
        </form>

    </div>
</div>

@endsection