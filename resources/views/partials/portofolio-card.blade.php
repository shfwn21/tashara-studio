@php
    $grads = [
        'linear-gradient(135deg,#F7931E,#7a3e00)',
        'linear-gradient(135deg,#222,#F7931E)',
        'linear-gradient(135deg,#3a2406,#111)',
        'linear-gradient(135deg,#ffb347,#222)',
    ];
@endphp
<div class="card border-0 shadow-sm card-hover h-100 overflow-hidden">
    @if($item->imageUrl())
        <img src="{{ $item->imageUrl() }}" class="card-img-top portofolio-image" alt="{{ $item->title }}" loading="lazy">
    @else
        <div class="portofolio-placeholder d-flex align-items-center justify-content-center text-white" style="background:{{ $grads[$item->id % 4] }}">
            <i class="bi bi-camera fs-1"></i>
        </div>
    @endif
    <div class="card-body">
        <span class="badge bg-dark mb-1">{{ $item->category }}</span>
        <h6 class="mb-0">{{ $item->title }}</h6>
        @if($item->description)<small class="text-muted">{{ $item->description }}</small>@endif
    </div>
</div>
