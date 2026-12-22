@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container py-5" style="max-width:460px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="text-center mb-3"><img src="{{ asset('images/logo.png') }}" height="70" alt=""><h4 class="mt-2">Masuk</h4></div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
                <button class="btn btn-brand w-100">Masuk</button>
            </form>
            <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </div>
    </div>
</div>
@endsection
