@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <div class="auth-card">
        <h1>Create an account</h1>
        <p class="muted">Join the library to start borrowing books.</p>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label>Name <input type="text" name="name" value="{{ old('name') }}"></label>
            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Email <input type="email" name="email" value="{{ old('email') }}"></label>
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Password <input type="password" name="password"></label>
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Type it again <input type="password" name="password_confirmation"></label>
            <button type="submit">Create account</button>
        </form>
        <p class="muted">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
    </div>
@endsection
