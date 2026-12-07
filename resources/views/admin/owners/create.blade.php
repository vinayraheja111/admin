@extends('layouts.admin')

@section('title', 'Add Restaurant Owner')
@section('page-heading', 'Add Restaurant Owner')
@section('page-description', 'Create a new restaurant owner account')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.owners.store') }}" method="POST">
            @include('admin.owners._form')
        </form>

    </div>
</div>

@endsection