@extends('layouts.admin')

@section('title', 'Edit Restaurant Owner')
@section('page-heading', 'Edit Restaurant Owner')
@section('page-description', 'Update owner details and branch assignments')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('admin.owners.update', $owner->id) }}" method="POST">
            @method('PUT')
            @include('admin.owners._form')
        </form>

    </div>
</div>

@endsection