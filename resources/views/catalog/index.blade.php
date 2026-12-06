@extends('layouts.app')
@section('title', 'Product Catalog')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Product Catalog</h1>
    <a href="{{ route('catalog.create') }}" class="btn btn-primary">Add product</a>
</div>

<div class="card shadow-sm p-3 table-responsive">
<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Product</th><th>SKU</th><th>Category</th>
            <th>Suppliers</th><th>Price</th><th>Qty</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->title }}</td>
            <td>{{ $item->sku }}</td>
            <td>{{ $item->category->name }}</td>
            <td>
                @foreach($item->suppliers as $supplier)
                    <span class="badge text-bg-secondary">{{ $supplier->name }}</span>
                @endforeach
            </td>
            <td>${{ number_format($item->price, 2) }}</td>
            <td>{{ $item->quantity }}</td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('catalog.show', $item) }}">View</a>
                @can('update', $item)
                <a class="btn btn-sm btn-outline-warning" href="{{ route('catalog.edit', $item) }}">Edit</a>
                @endcan
                @can('delete', $item)
<form class="d-inline" method="POST" action="{{ route('catalog.destroy', $item) }}" onsubmit="return confirm('Delete product?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
@endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="8">No products found.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $items->links('pagination::bootstrap-5') }}
</div>
@endsection