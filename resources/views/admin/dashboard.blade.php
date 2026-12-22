@extends('layouts.app')
@section('title', 'Admin')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Dashboard <span>Admin</span></h2>
    @include('partials.admin-nav')

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Booking', $totalBookings, 'bi-calendar-check'],
            ['Booking Aktif', $activeBookings, 'bi-lightning'],
            ['Pembayaran Menunggu', $pendingPayments->count(), 'bi-hourglass-split'],
            ['Pendapatan Terverifikasi', \App\Support\Money::rp($revenue), 'bi-cash-stack'],
        ] as [$label, $val, $icon])
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm"><div class="card-body">
            <i class="bi {{ $icon }} text-brand fs-3"></i>
            <div class="fs-4 fw-bold">{{ $val }}</div><small class="text-muted">{{ $label }}</small>
        </div></div></div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>Pembayaran Perlu Diverifikasi</h5>
                @forelse($pendingPayments as $p)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                        <div><strong>{{ $p->booking->code }}</strong> - {{ $p->typeLabel() }} {{ \App\Support\Money::rp($p->amount) }}<br><span class="text-muted">{{ $p->booking->user->name }}</span></div>
                        <a href="{{ route('admin.bookings.show', $p->booking) }}" class="btn btn-sm btn-brand">Periksa</a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Tidak ada pembayaran menunggu.</p>
                @endforelse
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>Jadwal Mendatang</h5>
                @forelse($upcoming as $b)
                    <div class="d-flex justify-content-between border-bottom py-2 small">
                        <div><strong>{{ $b->event_date->format('d M Y') }}</strong> {{ $b->start_time }} - {{ $b->package->name }}<br>
                            <span class="text-muted">{{ $b->user->name }} &middot; {{ collect([$b->photographer?->name, $b->videographer?->name])->filter()->implode(', ') }}</span></div>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark align-self-center">Detail</a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada jadwal.</p>
                @endforelse
            </div></div>
        </div>
    </div>
</div>
@endsection
