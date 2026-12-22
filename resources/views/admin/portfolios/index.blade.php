@extends('layouts.app')
@section('title', 'Admin - Portofolio')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Kelola <span>Portofolio</span></h2>
    @include('partials.admin-nav')
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-brand btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Karya</a>
    <div class="row g-3">
        @foreach($portfolios as $item)
        <div class="col-6 col-lg-3">
            @include('partials.portfolio-card', ['item' => $item])
            <div class="d-flex gap-1 mt-2">
                <a href="{{ route('admin.portfolios.edit', $item) }}" class="btn btn-sm btn-outline-dark flex-fill">Edit</a>
                <form method="POST" action="{{ route('admin.portfolios.destroy', $item) }}" class="flex-fill" onsubmit="return confirm('Hapus karya ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100">Hapus</button></form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
