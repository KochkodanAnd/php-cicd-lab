@extends('layouts.app')
@section('title', $editing ? 'Edit product' : 'Add product')

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width:800px">
    <h2 class="mb-4">{{ $editing ? 'Edit product' : 'Add product' }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">Please correct the validation errors below.</div>
    @endif

    <form method="POST" action="{{ $editing ? route('catalog.update', $item) : route('catalog.store') }}">
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <x-form.input name="title" label="Product name" :value="$item->title" />
        <x-form.input name="sku" label="SKU" :value="$item->sku" />

        <div class="row">
            <div class="col">
                <x-form.input name="price" label="Price ($)" type="number" step="0.01" :value="$item->price" />
            </div>
            <div class="col">
                <x-form.input name="quantity" label="Quantity" type="number" :value="$item->quantity" />
            </div>
        </div>

        <x-form.input name="location_zone" label="Warehouse zone" :value="$item->location_zone" />

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">Select category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Suppliers</label>
            <div class="row">
                @foreach($suppliers as $supplier)
                    <div class="col-md-6 form-check">
                        <input class="form-check-input" type="checkbox" name="suppliers[]" id="supplier_{{ $supplier->id }}" value="{{ $supplier->id }}"
                            @checked(in_array($supplier->id, old('suppliers', $editing && !session()->hasOldInput() ? $item->suppliers->pluck('id')->all() : [])))>
                        <label class="form-check-label" for="supplier_{{ $supplier->id }}">{{ $supplier->name }}</label>
                    </div>
                @endforeach
            </div>
            @error('suppliers')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            @error('suppliers.*')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-success">Save product</button>
        <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection