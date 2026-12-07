@extends('layouts.admin')

@section('title', 'Edit Delivery Partner')
@section('page-heading', 'Edit Delivery Partner')
@section('page-description', 'Update delivery partner details')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.delivery-partners.update', $partner->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.delivery-partners._form')
        </form>
    </div>
</div>
@endsection