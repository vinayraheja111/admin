
@extends('layouts.owner')

@section('title', 'Add Banner')

@section('page-heading', 'Add Banner')

@section('page-description', 'Create a new promotional banner for your branch')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <form action="{{ route('owner.banners.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @include('owner.banners._form')

    </form>

</div>

@endsection
