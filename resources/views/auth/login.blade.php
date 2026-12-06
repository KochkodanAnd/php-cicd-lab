@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width:450px">
    <h2 class="mb-4">Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-form.input name="email" label="Email" type="email" required />
        <x-form.input name="password" label="Password" type="password" required />
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label for="remember">Remember me</label>
        </div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
    <a class="mt-3" href="{{ route('register') }}">Create account</a>
</div>
@endsection