@extends('layouts.admin')

@section('title', 'Edit City')
@section('page-heading', 'Edit City')
@section('page-description', 'Update city information')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.cities.update', $city->id) }}" method="POST">
            @method('PUT')
            @include('admin.cities._form')
        </form>

    </div>
</div>

@endsection