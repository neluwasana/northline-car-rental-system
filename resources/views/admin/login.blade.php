@extends('admin.layout')

@section('title', 'Administrator sign in')

@section('content')
    <section class="admin-login-card">
        <p class="eyebrow">NORTHLINE RENTALS</p>
        <h1>Administrator sign in</h1>
        <p class="admin-muted">Sign in to manage vehicle details and fleet photos.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <div class="admin-field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus maxlength="255">
            </div>
            <div class="admin-field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-dark w-100" type="submit">Sign in</button>
        </form>
        <a class="admin-back-link" href="{{ route('home') }}">← Return to the website</a>
    </section>
@endsection
