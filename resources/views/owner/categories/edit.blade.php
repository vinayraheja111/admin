@extends('layouts.owner')

@section('title', 'Edit Category')
@section('page-heading', 'Edit Category')
@section('page-description', 'Update your food category')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <form action="{{ route('owner.categories.update', $category->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('owner.categories._form')
    </form>
</div>
@endsection
