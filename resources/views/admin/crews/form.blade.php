@extends('layouts.app')
@section('title', 'Admin - Form Crew')

@section('content')
<div class="container py-4" style="max-width:640px">
    @include('partials.admin-nav')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h5>{{ $crew->exists ? 'Edit' : 'Tambah' }} Crew</h5>
        <form method="POST" action="{{ $crew->exists ? route('admin.crews.update', $crew) : route('admin.crews.store') }}">
            @csrf
            @if($crew->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name', $crew->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Peran</label>
                <select name="role" class="form-select">
                    <option value="fotografer" @selected(old('role', $crew->role) === 'fotografer')>Fotografer</option>
                    <option value="videografer" @selected(old('role', $crew->role) === 'videografer')>Videografer</option>
                </select></div>
            <div class="mb-3"><label class="form-label">Spesialisasi</label>
                <input type="text" name="specialty" value="{{ old('specialty', $crew->specialty) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Bio</label>
                <textarea name="bio" rows="2" class="form-control">{{ old('bio', $crew->bio) }}</textarea></div>
            <div class="mb-3"><label class="form-label">Instagram</label>
                <input type="text" name="instagram" value="{{ old('instagram', $crew->instagram) }}" class="form-control"></div>
            <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="act" @checked(old('is_active', $crew->is_active))><label for="act" class="form-check-label">Aktif</label></div>
            <button class="btn btn-brand">Simpan</button>
            <a href="{{ route('admin.crews.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
</div>
@endsection
