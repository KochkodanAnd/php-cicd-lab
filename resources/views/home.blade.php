@extends('layouts.app')
@section('title', 'Warehouse Dashboard')

@section('content')
<div class="card shadow-sm p-5 mb-4">
    <h1 class="display-5 fw-bold">Warehouse Management</h1>
    <p class="lead text-muted">Inventory control and supplier management system.</p>
    <div>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary">Open inventory</a>
        <a href="{{ route('catalog.create') }}" class="btn btn-outline-primary">Add product</a>
    </div>
</div>
<div class="row g-3">
    @foreach(['Products' => \App\Models\Inventory\StockItem::count(), 'Categories' => \App\Models\Inventory\Category::count(), 'Suppliers' => \App\Models\Inventory\Supplier::count()] as $label => $count)
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <div class="text-muted">{{ $label }}</div>
                <h2>{{ $count }}</h2>
            </div>
        </div>
    @endforeach
</div>
@endsection