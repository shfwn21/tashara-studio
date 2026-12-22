@extends('layouts.app')
@section('title', 'Admin - Paket')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Kelola <span>Paket</span></h2>
    @include('partials.admin-nav')
    <a href="{{ route('admin.packages.create') }}" class="btn btn-brand btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Paket</a>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Jenis</th><th>Durasi</th><th>Harga</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($packages as $p)
                <tr>
                    <td>{{ $p->name }}</td><td>{{ $p->typeLabel() }}</td><td>{{ $p->duration_hours }} jam</td>
                    <td>{{ \App\Support\Money::rp($p->price) }}</td>
                    <td><span class="badge text-bg-{{ $p->is_active ? 'success' : 'secondary' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.packages.edit', $p) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <form method="POST" action="{{ route('admin.packages.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
</div>
@endsection
