@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
    <div class="auth-card">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to borrow books and manage the library.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
            </label>
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Password
                <input type="password" name="password">
            </label>
            <button type="submit">Sign in</button>
        </form>
        <p class="muted">No account yet? <a href="{{ route('register') }}">Create one</a></p>
    </div>
@endsection
