@extends('layouts.app')
@section('title', 'Booking ' . $booking->code)

@section('content')
@php
    $money = fn ($n) => \App\Support\Money::rp($n);
    $nextType = $booking->nextPaymentType();
    $pending = $booking->pendingPayment();
@endphp
<div class="container py-4">
    <a href="{{ route('booking.index') }}" class="small">&larr; Booking saya</a>
    <div class="d-flex justify-content-between align-items-center my-2">
        <h3 class="mb-0">{{ $booking->code }}</h3>
        <span class="badge fs-6 text-bg-{{ $booking->statusBadge() }}">{{ $booking->statusLabel() }}</span>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h5>Detail Booking</h5>
                <dl class="row mb-0 small">
                    <dt class="col-5">Paket</dt><dd class="col-7">{{ $booking->package->name }} ({{ $booking->package->typeLabel() }})</dd>
                    <dt class="col-5">Tanggal</dt><dd class="col-7">{{ $booking->event_date->format('d M Y') }}, {{ $booking->start_time }}</dd>
                    <dt class="col-5">Durasi</dt><dd class="col-7">{{ $booking->package->duration_hours }} jam</dd>
                    <dt class="col-5">Lokasi</dt><dd class="col-7">{{ $booking->location }}</dd>
                    @if($booking->photographer)<dt class="col-5">Fotografer</dt><dd class="col-7">{{ $booking->photographer->name }}</dd>@endif
                    @if($booking->videographer)<dt class="col-5">Videografer</dt><dd class="col-7">{{ $booking->videographer->name }}</dd>@endif
                    @if($booking->notes)<dt class="col-5">Catatan</dt><dd class="col-7">{{ $booking->notes }}</dd>@endif
                </dl>
            </div></div>

            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h5>Ringkasan Pembayaran</h5>
                <div class="d-flex justify-content-between"><span>Total</span><strong>{{ $money($booking->total_price) }}</strong></div>
                <div class="d-flex justify-content-between"><span>DP ({{ config('tashara.dp_percent') }}%)</span><span>{{ $money($booking->dp_amount) }}</span></div>
                <div class="d-flex justify-content-between text-success"><span>Sudah terverifikasi</span><span>{{ $money($booking->paidAmount()) }}</span></div>
                <div class="d-flex justify-content-between fw-bold"><span>Sisa tagihan</span><span>{{ $money($booking->remainingAmount()) }}</span></div>
            </div></div>

            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>Riwayat Pembayaran</h5>
                @forelse($booking->payments as $pay)
                    <div class="border rounded p-2 mb-2 small">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $pay->typeLabel() }} - {{ $money($pay->amount) }}</strong>
                            <span class="badge text-bg-{{ $pay->statusBadge() }}">{{ $pay->statusLabel() }}</span>
                        </div>
                        <div class="text-muted">{{ $pay->method }} a.n. {{ $pay->sender_name }} &middot; {{ $pay->created_at->format('d M Y H:i') }}</div>
                        @if($pay->admin_note)<div class="text-danger">Catatan admin: {{ $pay->admin_note }}</div>@endif
                        <a href="{{ route('payment.proof', $pay) }}" target="_blank">Lihat bukti</a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada pembayaran.</p>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-6">
            @if($nextType)
            <div class="card border-0 shadow-sm border-start border-4 border-warning"><div class="card-body">
                <h5>Bayar {{ $nextType === 'dp' ? 'DP' : 'Pelunasan' }}: {{ $money($booking->nextPaymentAmount()) }}</h5>
                @if($nextType === 'dp' && $booking->dp_due_at)
                    <p class="small text-danger mb-2"><i class="bi bi-clock"></i> Batas bayar DP: {{ $booking->dp_due_at->format('d M Y H:i') }}</p>
                @endif
                <p class="small">Transfer sesuai nominal ke salah satu rekening:</p>
                <ul class="small">
                    @foreach(config('tashara.banks') as $bank)
                        <li><strong>{{ $bank['name'] }}</strong> {{ $bank['number'] }} a.n. {{ $bank['holder'] }}</li>
                    @endforeach
                </ul>

                @if($pending)
                    <div class="alert alert-warning small mb-0">Bukti {{ $pending->typeLabel() }} sudah diunggah dan menunggu verifikasi admin.</div>
                @else
                    <form method="POST" action="{{ route('payment.store', $booking) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Transfer ke bank</label>
                            <select name="method" class="form-select @error('method') is-invalid @enderror" required>
                                @foreach(config('tashara.banks') as $bank)<option value="{{ $bank['name'] }}" @selected(old('method') == $bank['name'])>{{ $bank['name'] }}</option>@endforeach
                            </select>
                            @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Nama pengirim</label>
                            <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" class="form-control @error('sender_name') is-invalid @enderror" required>
                            @error('sender_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Bukti transfer (JPG/PNG/PDF, maks 4 MB)</label>
                            <input type="file" name="proof" class="form-control @error('proof') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-brand w-100">Kirim Bukti Pembayaran</button>
                    </form>
                @endif
            </div></div>
            @elseif($booking->status === 'dibatalkan')
                <div class="alert alert-danger">Booking ini dibatalkan.</div>
            @elseif($booking->status === 'selesai')
                <div class="alert alert-secondary">Booking selesai. Terima kasih sudah memakai Tashara Studio!</div>
            @else
                <div class="alert alert-success">Pembayaran lunas. Sampai jumpa di hari sesi!</div>
            @endif

            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="{{ $booking->whatsappLink() }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp"></i> Tanya via WhatsApp</a>
                @if($booking->canBeCancelledByCustomer())
                    <form method="POST" action="{{ route('booking.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">@csrf
                        <button class="btn btn-outline-danger">Batalkan Booking</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
