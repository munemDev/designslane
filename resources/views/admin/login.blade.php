@extends('layouts.admin')
@section('title', 'Sign in')
@section('content')
<main class="admin-login">
    <form method="post" action="{{ route('admin.login.attempt') }}" class="admin-login-card" novalidate>
        @csrf
        <img src="{{ site_asset(site('logo')) }}" alt="{{ site('brand_name') }}" width="174" height="34" class="mb-4">
        <h1 class="h4 mb-1">Admin sign in</h1>
        <p class="text-secondary small mb-4">Authorised staff only.</p>
        @error('email')<div class="alert alert-danger py-2 small" role="alert">{{ $message }}</div>@enderror
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Keep me signed in</label>
        </div>
        <button class="btn btn-primary w-100">Sign in</button>
    </form>
</main>
@endsection
