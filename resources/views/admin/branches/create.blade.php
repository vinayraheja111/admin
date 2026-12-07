@extends('layouts.admin')

@section('title', 'Add Branch')

@section('page-heading', 'Add New Branch')

@section('page-description', 'Create a new restaurant branch')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.branches.store') }}" method="POST">

            @include('admin.branches._form')

        </form>

    </div>
</div>

@endsection