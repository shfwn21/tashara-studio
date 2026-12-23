@extends('layouts.app')
@section('title', 'Admin - Form Portofolio')

@section('content')
<div class="container py-4" style="max-width:640px">
    @include('partials.admin-nav')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h5>{{ $portofolio->exists ? 'Edit' : 'Tambah' }} Karya</h5>
        <form method="POST" enctype="multipart/form-data" action="{{ $portofolio->exists ? route('admin.portofolios.update', $portofolio) : route('admin.portofolios.store') }}">
            @csrf
            @if($portofolio->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Judul</label>
                <input type="text" name="title" value="{{ old('title', $portofolio->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $portofolio->category) }}" class="form-control @error('category') is-invalid @enderror" placeholder="Portrait / Event / Produk / Video" required>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $portofolio->description) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Foto (maks 4 MB)</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($portofolio->imageUrl())<img src="{{ $portofolio->imageUrl() }}" class="img-thumbnail mt-2" style="max-height:120px">@endif</div>
            <button class="btn btn-brand">Simpan</button>
            <a href="{{ route('admin.portofolios.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
</div>
@endsection
