@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card">
        <h2>📝 Daftar Akun</h2>

        {{-- Pesan sukses dari redirect --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/register">
            @csrf {{-- WAJIB di setiap form Laravel --}}

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe">
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="john@email.com">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter">
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn btn-blue">Daftar Sekarang</button>
        </form>

        <div class="link">Sudah punya akun? <a href="/login">Login di sini</a></div>
    </div>
@endsection
