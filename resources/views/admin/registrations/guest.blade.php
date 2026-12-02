@extends('layouts.app')
@section('title', 'Tambah Tamu')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-1">Tambah Tamu</h4>
    <p class="text-muted small">Tamu langsung berstatus diterima. QR code otomatis dibuat dan dikirim ke email tamu.</p>
    <form method="POST" action="{{ route('admin.guests.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Event</label>
            <select name="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                <option value="">— pilih event —</option>
                @foreach($events as $e) <option value="{{ $e->id }}" @selected(old('event_id') == $e->id)>{{ $e->title }} ({{ $e->start_at->format('d M Y') }})</option> @endforeach
            </select>
            @error('event_id') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
        <div class="mb-3"><label class="form-label">Nama Tamu</label>
            <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
        <div class="mb-3"><label class="form-label">Email Tamu</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
        <button class="btn btn-primary">Tambah & Kirim QR</button>
    </form>
</div></div>
</div></div>
@endsection
