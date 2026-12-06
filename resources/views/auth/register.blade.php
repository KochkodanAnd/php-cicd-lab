@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width:450px">
    <h2 class="mb-4">Register</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-form.input name="name" label="Name" required />
        <x-form.input name="email" label="Email" type="email" required />
        <x-form.input name="password" label="Password" type="password" required />
        <x-form.input name="password_confirmation" label="Confirm password" type="password" required />
        <button class="btn btn-success w-100">Register</button>
    </form>
</div>
@endsection