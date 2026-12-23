<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach([
        ['admin.dashboard', 'Dashboard', 'bi-speedometer2', 'admin.dashboard'],
        ['admin.bookings.index', 'Booking', 'bi-calendar-check', 'admin.bookings.*'],
        ['admin.packages.index', 'Paket', 'bi-box', 'admin.packages.*'],
        ['admin.crews.index', 'Crew', 'bi-people', 'admin.crews.*'],
        ['admin.portofolios.index', 'Portofolio', 'bi-images', 'admin.portofolios.*'],
    ] as [$route, $label, $icon, $pattern])
        <a href="{{ route($route) }}" class="btn btn-sm {{ request()->routeIs($pattern) ? 'btn-brand' : 'btn-outline-dark' }}"><i class="bi {{ $icon }}"></i> {{ $label }}</a>
    @endforeach
</div>
