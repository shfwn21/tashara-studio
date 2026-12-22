@extends('layouts.app')
@section('title', 'Booking')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-3">Booking <span>Jasa Foto &amp; Video</span></h2>
    <form method="POST" action="{{ route('booking.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h5>1. Pilih Paket</h5>
                <select name="package_id" id="package" class="form-select @error('package_id') is-invalid @enderror" required>
                    <option value="">-- pilih paket --</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}" data-type="{{ $p->type }}" data-price="{{ $p->price }}" data-dp="{{ $p->dpAmount() }}"
                            @selected(old('package_id', $selectedPackage) == $p->id)>{{ $p->name }} ({{ $p->typeLabel() }}) - {{ \App\Support\Money::rp($p->price) }}</option>
                    @endforeach
                </select>
                @error('package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>

            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h5>2. Jadwal &amp; Lokasi</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="event_date" id="event_date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('event_date') }}" class="form-control @error('event_date') is-invalid @enderror" required>
                        @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jam mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-control @error('start_time') is-invalid @enderror" required>
                        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div></div>

            <div class="card border-0 shadow-sm"><div class="card-body">
                <h5>3. Pilih Crew</h5>
                <p class="small text-muted" id="crew-hint" aria-live="polite">Pilih paket dahulu. Crew yang sudah terjadwal di tanggal tersebut ditandai dan tidak bisa dipilih.</p>
                <div class="row g-3">
                    <div class="col-md-6" id="box-photo" style="display:none">
                        <label class="form-label"><i class="bi bi-camera"></i> Fotografer</label>
                        <select name="photographer_id" id="photographer" class="form-select @error('photographer_id') is-invalid @enderror">
                            <option value="">-- pilih fotografer --</option>
                            @foreach($photographers as $c)
                                <option value="{{ $c->id }}" @selected(old('photographer_id') == $c->id)>{{ $c->name }}{{ $c->specialty ? ' - '.$c->specialty : '' }}</option>
                            @endforeach
                        </select>
                        @error('photographer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" id="box-video" style="display:none">
                        <label class="form-label"><i class="bi bi-camera-video"></i> Videografer</label>
                        <select name="videographer_id" id="videographer" class="form-select @error('videographer_id') is-invalid @enderror">
                            <option value="">-- pilih videografer --</option>
                            @foreach($videographers as $c)
                                <option value="{{ $c->id }}" @selected(old('videographer_id') == $c->id)>{{ $c->name }}{{ $c->specialty ? ' - '.$c->specialty : '' }}</option>
                            @endforeach
                        </select>
                        @error('videographer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div></div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:90px"><div class="card-body">
                <h5>Ringkasan Biaya</h5>
                <div class="d-flex justify-content-between"><span>Total</span><strong id="sum-total">-</strong></div>
                <div class="d-flex justify-content-between text-brand"><span>DP {{ config('tashara.dp_percent') }}% (bayar sekarang)</span><strong id="sum-dp">-</strong></div>
                <div class="d-flex justify-content-between text-muted"><span>Pelunasan</span><span id="sum-rest">-</span></div>
                <hr>
                <p class="small text-muted">DP harus dibayar maksimal {{ config('tashara.dp_hours') }} jam setelah booking dibuat, jika tidak booking otomatis batal.</p>
                <button class="btn btn-brand w-100">Buat Booking</button>
            </div></div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pkg = document.getElementById('package');
    const date = document.getElementById('event_date');
    const boxPhoto = document.getElementById('box-photo');
    const boxVideo = document.getElementById('box-video');
    const selPhoto = document.getElementById('photographer');
    const selVideo = document.getElementById('videographer');
    let availabilityRequest;
    const rp = n => 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    function refreshPackage() {
        const opt = pkg.options[pkg.selectedIndex];
        const type = opt ? opt.dataset.type : '';
        boxPhoto.style.display = (type === 'foto' || type === 'foto_video') ? '' : 'none';
        boxVideo.style.display = (type === 'video' || type === 'foto_video') ? '' : 'none';
        if (opt && opt.dataset.price) {
            const total = +opt.dataset.price, dp = +opt.dataset.dp;
            document.getElementById('sum-total').textContent = rp(total);
            document.getElementById('sum-dp').textContent = rp(dp);
            document.getElementById('sum-rest').textContent = rp(total - dp);
        } else {
            ['sum-total', 'sum-dp', 'sum-rest'].forEach(id => document.getElementById(id).textContent = '-');
        }
    }

    function markBusy(select, busy) {
        Array.from(select.options).forEach(o => {
            if (!o.value) return;
            const isBusy = busy.includes(parseInt(o.value));
            o.disabled = isBusy;
            o.textContent = o.textContent.replace(' (sudah terjadwal)', '') + (isBusy ? ' (sudah terjadwal)' : '');
            if (isBusy && o.selected) select.value = '';
        });
    }

    function refreshAvailability() {
        if (!date.value) return;
        if (availabilityRequest) availabilityRequest.abort();
        availabilityRequest = new AbortController();
        const hint = document.getElementById('crew-hint');
        hint.textContent = 'Memeriksa ketersediaan crew...';
        fetch(@json(route('booking.availability')) + '?date=' + encodeURIComponent(date.value), {
            headers: { 'Accept': 'application/json' },
            signal: availabilityRequest.signal
        })
            .then(r => {
                if (!r.ok) throw new Error('Availability request failed');
                return r.json();
            })
            .then(d => {
                markBusy(selPhoto, d.busy);
                markBusy(selVideo, d.busy);
                hint.textContent = 'Ketersediaan crew diperbarui. Crew yang sudah terjadwal ditandai dan tidak bisa dipilih.';
            })
            .catch(error => {
                if (error.name === 'AbortError') return;
                hint.textContent = 'Ketersediaan belum dapat diperiksa. Pilihan akan divalidasi kembali saat booking dikirim.';
            });
    }

    pkg.addEventListener('change', refreshPackage);
    date.addEventListener('change', refreshAvailability);
    refreshPackage();
    refreshAvailability();
})();
</script>
@endpush
