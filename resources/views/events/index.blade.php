@extends('layouts.app')
@section('title', 'Daftar Event')
@section('content')
<div class="page-head">
    <h4>Daftar Event</h4>
</div>

@include('events._filter', ['route' => 'events.index'])

@if($events->isEmpty())
    <div class="empty-state">
        <i class="bi bi-calendar-x"></i>
        <p class="mt-2 mb-0">Belum ada event pada kategori ini.</p>
    </div>
@else
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        @foreach($events as $event)
            @include('events._card', ['event' => $event, 'regs' => $regs])
        @endforeach
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
@endif
@endsection
