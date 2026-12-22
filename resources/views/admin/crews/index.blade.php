@extends('layouts.app')
@section('title', 'Admin - Crew')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Kelola <span>Crew</span></h2>
    @include('partials.admin-nav')
    <a href="{{ route('admin.crews.create') }}" class="btn btn-brand btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Crew</a>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Peran</th><th>Spesialisasi</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($crews as $c)
                <tr>
                    <td>{{ $c->name }}</td><td>{{ $c->roleLabel() }}</td><td>{{ $c->specialty }}</td>
                    <td><span class="badge text-bg-{{ $c->is_active ? 'success' : 'secondary' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.crews.edit', $c) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <form method="POST" action="{{ route('admin.crews.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus crew ini?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
</div>
@endsection
