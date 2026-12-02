@extends('layouts.app')
@section('title', $event->exists ? 'Edit Event' : 'Event Baru')
@section('content')
<div class="card shadow-sm"><div class="card-body p-4">
    <h4 class="mb-3">{{ $event->exists ? 'Edit Event' : 'Event Baru' }}</h4>
    <form method="POST" enctype="multipart/form-data"
          action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
        @csrf @if($event->exists) @method('PUT') @endif

        <div class="mb-3"><label class="form-label">Gambar Event <span class="text-muted small">(JPG/PNG/WEBP, maks 2 MB, disarankan rasio 16:9)</span></label>
            <div class="mb-2">
                <img id="preview" class="img-preview" alt="Pratinjau gambar"
                     src="{{ $event->image_url ?: asset('images/logo.png') }}"
                     style="{{ $event->image_url ? '' : 'object-fit:contain;padding:1.5rem;background:#0E1F3F' }}">
            </div>
            <input type="file" name="image" id="imageInput" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if($event->image)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage">
                    <label class="form-check-label" for="removeImage">Hapus gambar saat ini</label>
                </div>
            @endif
        </div>

        <div class="mb-3"><label class="form-label">Judul</label>
            <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $event->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>

        <div class="mb-3"><label class="form-label">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $event->description) }}</textarea></div>

        <div class="mb-3"><label class="form-label">Lokasi</label>
            <input name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $event->location) }}" required>
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>

        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">Mulai</label>
                <input type="datetime-local" name="start_at" class="form-control @error('start_at') is-invalid @enderror"
                       value="{{ old('start_at', $event->start_at?->format('Y-m-d\TH:i')) }}" required>
                @error('start_at') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
            <div class="col-md-4 mb-3"><label class="form-label">Selesai</label>
                <input type="datetime-local" name="end_at" class="form-control @error('end_at') is-invalid @enderror"
                       value="{{ old('end_at', $event->end_at?->format('Y-m-d\TH:i')) }}" required>
                @error('end_at') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
            <div class="col-md-4 mb-3"><label class="form-label">Kuota (opsional)</label>
                <input type="number" min="1" name="quota" class="form-control" value="{{ old('quota', $event->quota) }}"></div>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection

@push('scripts')
<script>
document.getElementById('imageInput').addEventListener('change', e => {
    const f = e.target.files[0];
    if (!f) return;
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(f);
    img.style.cssText = '';
});
</script>
@endpush
