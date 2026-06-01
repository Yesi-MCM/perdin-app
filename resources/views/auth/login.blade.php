@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="brand-container">
            <div class="brand-logo-custom">
                <div class="brand-rhombus rhombus-1"></div>
                <div class="brand-rhombus rhombus-2"></div>
                <div class="brand-rhombus rhombus-3"></div>
            </div>
            <div class="brand-name">AKHDANI</div>
            <div class="auth-subtitle">Sistem Pengelolaan Perjalanan Dinas</div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.perform') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-input" placeholder="Masukkan username" required value="{{ old('username') }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-input" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Log In</button>
        </form>

        <div class="auth-footer">
            <a href="#" class="auth-link">Lupa password?</a>
        </div>
    </div>
</div>
@endsection
