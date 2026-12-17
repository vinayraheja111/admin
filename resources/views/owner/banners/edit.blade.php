
@extends('layouts.owner')

@section('title', 'Edit Banner')

@section('page-heading', 'Edit Banner')

@section('page-description', 'Update your promotional banner details')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <form action="{{ route('owner.banners.update', $banner->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('owner.banners._form')

    </form>

</div>

@endsection
