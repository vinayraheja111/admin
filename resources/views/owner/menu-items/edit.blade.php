
@extends('layouts.owner')

@section('title', 'Edit Food Item')
@section('page-heading', 'Edit Food Item')
@section('page-description', 'Update your food item details')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <form action="{{ route('owner.menu-items.update', $menuItem->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('owner.menu-items._form')
    </form>
</div>
@endsection
