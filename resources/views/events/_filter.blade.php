@php
    $tabs = [
        'all'      => ['Semua Event', 'bi-grid-3x3-gap'],
        'ongoing'  => ['Sedang Berlangsung', 'bi-broadcast'],
        'finished' => ['Telah Selesai', 'bi-check2-circle'],
    ];
@endphp
<div class="filter-pills mb-4">
    @foreach($tabs as $key => [$label, $icon])
        <a href="{{ route($route, $key === 'all' ? [] : ['filter' => $key]) }}" class="pill {{ $filter === $key ? 'active' : '' }}">
            <i class="bi {{ $icon }}"></i> {{ $label }} <span class="count">{{ $counts[$key] }}</span>
        </a>
    @endforeach
</div>
