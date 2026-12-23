@extends('layouts.app')
@section('title', 'Admin - Portofolio')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Kelola <span>Portofolio</span></h2>
    @include('partials.admin-nav')
    <a href="{{ route('admin.portofolios.create') }}" class="btn btn-brand btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Karya</a>
    <div class="row g-4">
        @foreach($portofolios as $item)
        <div class="col-6 col-lg-3 d-flex flex-column">
            <div class="flex-grow-1 d-flex flex-column">
                @include('partials.portofolio-card', ['item' => $item])
            </div>
            <div class="d-flex gap-2 mt-2">
                <a href="{{ route('admin.portofolios.edit', $item) }}" class="btn btn-sm btn-outline-dark flex-fill">Edit</a>
                <form method="POST" action="{{ route('admin.portofolios.destroy', $item) }}" class="flex-fill" onsubmit="return confirm('Hapus karya ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100">Hapus</button></form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
