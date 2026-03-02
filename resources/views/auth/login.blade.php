@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card">
        <h2>🔐 Login</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="john@email.com">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password kamu">
            </div>

            <button type="submit" class="btn btn-green">Masuk</button>
        </form>

        <div class="link">Belum punya akun? <a href="/register">Daftar di sini</a></div>
    </div>
@endsection
