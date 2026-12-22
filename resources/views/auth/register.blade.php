@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="container py-5" style="max-width:500px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="text-center mb-3"><img src="{{ asset('images/logo.png') }}" height="70" alt=""><h4 class="mt-2">Daftar Akun</h4></div>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                @foreach([['name','Nama lengkap','text'],['email','Email','email'],['phone','No. WhatsApp','text'],['password','Password (min. 8 karakter)','password'],['password_confirmation','Ulangi password','password']] as [$f,$l,$t])
                <div class="mb-3">
                    <label class="form-label">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $f }}" value="{{ $t === 'password' ? '' : old($f) }}" class="form-control @error($f) is-invalid @enderror" required>
                    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @endforeach
                <button class="btn btn-brand w-100">Daftar</button>
            </form>
            <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
