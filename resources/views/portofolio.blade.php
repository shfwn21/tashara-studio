@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <span class="badge rounded-pill text-bg-warning mb-2">Cerita yang tertangkap kamera</span>
        <h2 class="section-title mb-2">Portofolio <span>Tashara Studio</span></h2>
        <p class="text-muted mb-0">Temukan inspirasi untuk momen spesialmu berikutnya.</p>
    </div>
    <form method="GET" action="{{ route('portofolio') }}" class="row g-2 justify-content-center mb-4">
        <div class="col-md-5">
            <label class="visually-hidden" for="portofolio-search">Cari portofolio</label>
            <input id="portofolio-search" type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, kategori, atau cerita...">
        </div>
        <div class="col-md-3">
            <label class="visually-hidden" for="portofolio-category">Kategori</label>
            <select id="portofolio-category" name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-brand"><i class="bi bi-search"></i> Cari</button></div>
        @if(request()->filled('q') || request()->filled('category'))
            <div class="col-auto"><a href="{{ route('portofolio') }}" class="btn btn-outline-secondary">Reset</a></div>
        @endif
    </form>
    <div class="row g-3">
        @forelse($portofolios as $item)
            <div class="col-6 col-lg-4">@include('partials.portofolio-card', ['item' => $item])</div>
        @empty
            <div class="col-12"><p class="text-center text-muted py-5 mb-0">Portofolio tidak ditemukan. Coba kata kunci atau kategori lain.</p></div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $portofolios->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
