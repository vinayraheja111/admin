
@extends('layouts.owner')

@section('title', 'Add Food Item')
@section('page-heading', 'Add Food Item')
@section('page-description', 'Add a new food item to your branch menu')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <form action="{{ route('owner.menu-items.store') }}"
          method="POST" enctype="multipart/form-data">
        @include('owner.menu-items._form')
    </form>
</div>
@endsection
