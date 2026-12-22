@extends('layouts.app')
@section('title', 'Admin - Booking')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Kelola <span>Booking</span></h2>
    @include('partials.admin-nav')

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-lg-4">
            <label class="visually-hidden" for="booking-search">Cari booking</label>
            <input id="booking-search" type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Kode, nama, email, atau WhatsApp">
        </div>
        <div class="col-sm-4 col-lg-3">
        <select name="status" class="form-select form-select-sm" aria-label="Filter status booking">
            <option value="">Semua status</option>
            @foreach(['menunggu_dp' => 'Menunggu DP', 'terkonfirmasi' => 'Terkonfirmasi', 'lunas' => 'Lunas', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-dark"><i class="bi bi-funnel"></i> Filter</button></div>
        @if(request()->filled('q') || request()->filled('status'))
            <div class="col-auto"><a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        @endif
    </form>

    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Pelanggan</th><th>Paket</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td><strong>{{ $b->code }}</strong></td>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->package->name }}</td>
                    <td>{{ $b->event_date->format('d M Y') }}</td>
                    <td>{{ \App\Support\Money::rp($b->total_price) }}</td>
                    <td><span class="badge text-bg-{{ $b->statusBadge() }}">{{ $b->statusLabel() }}</span></td>
                    <td><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
