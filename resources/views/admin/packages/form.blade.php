@extends('layouts.app')
@section('title', 'Admin - Form Paket')

@section('content')
<div class="container py-4" style="max-width:640px">
    @include('partials.admin-nav')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h5>{{ $package->exists ? 'Edit' : 'Tambah' }} Paket</h5>
        <form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
            @csrf
            @if($package->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Nama paket</label>
                <input type="text" name="name" value="{{ old('name', $package->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Jenis</label>
                    <select name="type" class="form-select">
                        @foreach(['foto' => 'Foto', 'video' => 'Video', 'foto_video' => 'Foto + Video'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('type', $package->type) === $k)>{{ $v }}</option>
                        @endforeach
                    </select></div>
                <div class="col-md-4 mb-3"><label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" min="0" value="{{ old('price', $package->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-4 mb-3"><label class="form-label">Durasi (jam)</label>
                    <input type="number" name="duration_hours" min="1" max="24" value="{{ old('duration_hours', $package->duration_hours) }}" class="form-control" required></div>
            </div>
            <div class="mb-3"><label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-control">{{ old('description', $package->description) }}</textarea></div>
            <div class="mb-3"><label class="form-label">Fitur (satu per baris)</label>
                <textarea name="features" rows="4" class="form-control">{{ old('features', $package->features) }}</textarea></div>
            <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="act" @checked(old('is_active', $package->is_active))><label for="act" class="form-check-label">Aktif</label></div>
            <button class="btn btn-brand">Simpan</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
</div>
@endsection
