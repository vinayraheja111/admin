@extends('layouts.owner')

@section('title', 'Add Category')
@section('page-heading', 'Add Category')
@section('page-description', 'Create a new food category for your branch')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <form action="{{ route('owner.categories.store') }}"
          method="POST" enctype="multipart/form-data">
        @include('owner.categories._form')
    </form>
</div>
@endsection
