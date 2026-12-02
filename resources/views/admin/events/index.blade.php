@extends('layouts.app')
@section('title', 'Kelola Event')
@section('content')
<div class="page-head">
    <h4>Kelola Event</h4>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Event Baru</a>
</div>

@include('events._filter', ['route' => 'admin.events.index'])

<div class="table-responsive"><table class="table table-striped align-middle mb-0">
    <thead><tr><th>Gambar</th><th>Judul</th><th>Waktu</th><th>Lokasi</th><th>Status</th><th>Pendaftar</th><th></th></tr></thead>
    <tbody>
    @forelse($events as $e)
        <tr>
            <td>
                @if($e->image_url)
                    <img src="{{ $e->image_url }}" class="thumb-sm" alt="">
                @else
                    <img src="{{ asset('images/logo.png') }}" class="thumb-sm ph" alt="">
                @endif
            </td>
            <td class="fw-semibold">{{ $e->title }}</td>
            <td class="small">{{ $e->start_at->format('d M Y H:i') }}<br>{{ $e->end_at->format('d M Y H:i') }}</td>
            <td>{{ $e->location }}</td>
            <td><span class="badge text-bg-{{ $e->status_color }}">{{ $e->status_label }}</span></td>
            <td>{{ $e->registrations_count }}{{ $e->quota ? ' / '.$e->quota : '' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('admin.events.destroy', $e) }}" class="d-inline" onsubmit="return confirm('Hapus event ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada event pada kategori ini.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
