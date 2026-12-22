@extends('layouts.app')
@section('title', 'Booking Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Booking <span>Saya</span></h2>
        <a href="{{ route('booking.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Booking Baru</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Paket</th><th>Tanggal</th><th>Crew</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td><strong>{{ $b->code }}</strong></td>
                    <td>{{ $b->package->name }}</td>
                    <td>{{ $b->event_date->format('d M Y') }}<br><small class="text-muted">{{ $b->start_time }}</small></td>
                    <td class="small">{{ $b->photographer?->name }}{!! $b->photographer && $b->videographer ? '<br>' : '' !!}{{ $b->videographer?->name }}</td>
                    <td>{{ \App\Support\Money::rp($b->total_price) }}</td>
                    <td><span class="badge text-bg-{{ $b->statusBadge() }}">{{ $b->statusLabel() }}</span></td>
                    <td><a href="{{ route('booking.show', $b) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada booking.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
</div>
@endsection
