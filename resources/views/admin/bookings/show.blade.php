@extends('layouts.app')
@section('title', 'Admin - ' . $booking->code)

@section('content')
@php $money = fn ($n) => \App\Support\Money::rp($n); @endphp
<div class="container py-4">
    @include('partials.admin-nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ $booking->code }}</h3>
        <span class="badge fs-6 text-bg-{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h5>Pelanggan &amp; Acara</h5>
                <dl class="row small mb-0">
                    <dt class="col-5">Nama</dt><dd class="col-7">{{ $booking->user->name }}</dd>
                    <dt class="col-5">Email</dt><dd class="col-7">{{ $booking->user->email }}</dd>
                    <dt class="col-5">WhatsApp</dt><dd class="col-7">{{ $booking->user->phone }}</dd>
                    <dt class="col-5">Paket</dt><dd class="col-7">{{ $booking->package->name }}</dd>
                    <dt class="col-5">Tanggal</dt><dd class="col-7">{{ $booking->event_date->format('d M Y') }}, {{ $booking->start_time }}</dd>
                    <dt class="col-5">Lokasi</dt><dd class="col-7">{{ $booking->location }}</dd>
                    <dt class="col-5">Fotografer</dt><dd class="col-7">{{ $booking->photographer?->name ?? '-' }}</dd>
                    <dt class="col-5">Videografer</dt><dd class="col-7">{{ $booking->videographer?->name ?? '-' }}</dd>
                    <dt class="col-5">Catatan</dt><dd class="col-7">{{ $booking->notes ?: '-' }}</dd>
                    <dt class="col-5">Total</dt><dd class="col-7">{{ $money($booking->total_price) }}</dd>
                    <dt class="col-5">Terbayar</dt><dd class="col-7">{{ $money($booking->paidAmount()) }}</dd>
                </dl>
            </div></div>

            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>Ubah Status</h5>
                <div class="d-flex gap-2">
                    @if($booking->status === 'lunas')
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">@csrf
                            <input type="hidden" name="status" value="selesai"><button class="btn btn-success btn-sm">Tandai Selesai</button></form>
                    @endif
                    @unless(in_array($booking->status, ['selesai', 'dibatalkan']))
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">@csrf
                            <input type="hidden" name="status" value="dibatalkan"><button class="btn btn-outline-danger btn-sm">Batalkan</button></form>
                    @endunless
                </div>
                <small class="text-muted d-block mt-2">"Selesai" hanya bisa setelah status Lunas.</small>
            </div></div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>Pembayaran</h5>
                @forelse($booking->payments as $pay)
                    <div class="border rounded p-3 mb-3 small">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $pay->typeLabel() }} - {{ $money($pay->amount) }}</strong>
                            <span class="badge text-bg-{{ $pay->statusBadge() }}">{{ $pay->statusLabel() }}</span>
                        </div>
                        <div class="text-muted">{{ $pay->method }} a.n. {{ $pay->sender_name }} &middot; {{ $pay->created_at->format('d M Y H:i') }}</div>
                        @if($pay->admin_note)<div class="text-danger">Catatan: {{ $pay->admin_note }}</div>@endif
                        <a href="{{ route('payment.proof', $pay) }}" target="_blank" class="d-inline-block my-2">Buka bukti transfer</a>
                        @if($pay->status === 'menunggu_verifikasi')
                            <div class="d-flex flex-wrap gap-2 align-items-start">
                                <form method="POST" action="{{ route('admin.payments.verify', $pay) }}">@csrf
                                    <button class="btn btn-sm btn-success">Verifikasi</button></form>
                                <form method="POST" action="{{ route('admin.payments.reject', $pay) }}" class="d-flex gap-2">@csrf
                                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Alasan penolakan" required>
                                    <button class="btn btn-sm btn-outline-danger">Tolak</button></form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada bukti pembayaran.</p>
                @endforelse
            </div></div>
        </div>
    </div>
</div>
@endsection
