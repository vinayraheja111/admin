@extends('layouts.admin')

@section('title', 'Add City')
@section('page-heading', 'Add New City')
@section('page-description', 'Add a city under a state')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.cities.store') }}" method="POST">
            @include('admin.cities._form')
        </form>

    </div>
</div>

@endsection