@extends('layouts.app')
@section('title', $item->title)

@section('content')
<div class="card shadow-sm p-4">
    <h1>{{ $item->title }}</h1>
    <hr>
    <p><strong>SKU:</strong> {{ $item->sku }}</p>
    <p><strong>Price:</strong> ${{ $item->price }}</p>
    <p><strong>Quantity:</strong> {{ $item->quantity }}</p>
    <p><strong>Zone:</strong> {{ $item->location_zone }}</p>
    <p><strong>Category:</strong> {{ $item->category->name }}</p>
    <h5>Suppliers</h5>
    @foreach($item->suppliers as $supplier)
        <p>{{ $supplier->name }} - {{ $supplier->email }}</p>
    @endforeach
    <div>
        <a class="btn btn-warning" href="{{ route('catalog.edit', $item) }}">Edit</a>
        <a class="btn btn-secondary" href="{{ route('catalog.index') }}">Back</a>
    </div>
</div>
@endsection