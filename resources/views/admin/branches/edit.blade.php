@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('page-heading', 'Edit Branch')

@section('page-description', 'Update your branch details')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.branches.update', $branch->id) }}" method="POST">

            @method('PUT')

            @include('admin.branches._form')

        </form>

    </div>
</div>

@endsection