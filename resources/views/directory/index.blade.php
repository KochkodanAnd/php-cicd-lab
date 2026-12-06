@extends('layouts.app')
@section('title', $title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $title }}</h1>
    <a class="btn btn-primary" href="{{ route($prefix.'.create') }}">Add record</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card shadow-sm p-3">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>{{ $prefix === 'category-ui' ? 'Description' : 'Email' }}</th>
                <th>Products</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->description ?? $item->email }}</td>
                <td>{{ $item->products_count }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route($prefix.'.edit', $item->id) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route($prefix.'.destroy', $item->id) }}" onsubmit="return confirm('Delete record?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No records found.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $items->links('pagination::bootstrap-5') }}
</div>
@endsection