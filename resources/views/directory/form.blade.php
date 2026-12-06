@extends('layouts.app')
@section('title', $title)

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width:700px">
    <h2>{{ $editing ? 'Edit record' : 'Add record' }}</h2>

    <form method="POST" action="{{ $editing ? route($prefix.'.update', $item->id) : route($prefix.'.store') }}">
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <x-form.input name="name" label="Name" :value="$item->name" />

        @if($prefix === 'category-ui')
            <x-form.input name="description" label="Description" :value="$item->description" />
        @else
            <x-form.input name="email" label="Email" type="email" :value="$item->email" />
            <x-form.input name="phone" label="Phone" :value="$item->phone" />
        @endif

        <button class="btn btn-success">Save</button>
        <a class="btn btn-secondary" href="{{ route($prefix.'.index') }}">Cancel</a>
    </form>
</div>
@endsection