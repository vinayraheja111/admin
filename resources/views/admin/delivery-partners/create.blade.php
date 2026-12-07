@extends('layouts.admin')

@section('title', 'Add Delivery Partner')
@section('page-heading', 'Add Delivery Partner')
@section('page-description', 'Register a new delivery partner')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.delivery-partners.store') }}" method="POST">
            @csrf
            @include('admin.delivery-partners._form')
        </form>
    </div>
</div>
@endsection