@extends('layouts.app')
@section('title', 'Pendaftaran')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Pendaftaran</h4>
    <a href="{{ route('admin.guests.create') }}" class="btn btn-primary">+ Tambah Tamu</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="event_id" class="form-select" onchange="this.form.submit()">
            <option value="">Semua event</option>
            @foreach($events as $e) <option value="{{ $e->id }}" @selected(request('event_id') == $e->id)>{{ $e->title }}</option> @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach(['pending' => 'Menunggu', 'approved' => 'Diterima', 'rejected' => 'Ditolak'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="table-responsive"><table class="table table-striped bg-white align-middle">
    <thead><tr><th>Nama</th><th>Email</th><th>Event</th><th>Jenis</th><th>Status</th><th>Check-in</th><th></th></tr></thead>
    <tbody>
    @forelse($registrations as $r)
        <tr>
            <td>{{ $r->name }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ $r->event->title }}</td>
            <td>{{ $r->is_guest ? 'Tamu' : 'User' }}</td>
            <td><span class="badge text-bg-{{ ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$r->status] }}">{{ $r->status }}</span></td>
            <td class="small">{{ $r->checked_in_at?->format('d M H:i') ?? '-' }}</td>
            <td class="text-end text-nowrap">
                @if($r->status !== 'approved')
                    <form method="POST" action="{{ route('admin.registrations.approve', $r) }}" class="d-inline">@csrf <button class="btn btn-sm btn-success">Terima</button></form>
                @else
                    <form method="POST" action="{{ route('admin.registrations.resend', $r) }}" class="d-inline">@csrf <button class="btn btn-sm btn-outline-primary">Kirim ulang</button></form>
                @endif
                @if($r->status !== 'rejected' && ! $r->checked_in_at)
                    <form method="POST" action="{{ route('admin.registrations.reject', $r) }}" class="d-inline" onsubmit="return confirm('Tolak pendaftaran ini?')">@csrf <button class="btn btn-sm btn-outline-danger">Tolak</button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada pendaftaran.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $registrations->links() }}
@endsection
