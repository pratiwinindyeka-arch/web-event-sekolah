@php $reg = $regs[$event->id] ?? null; @endphp
<div class="col">
    <article class="card event-card h-100">
        <div class="event-thumb">
            @if($event->image_url)
                <img src="{{ $event->image_url }}" alt="{{ $event->title }}" loading="lazy">
            @else
                <div class="ph"><img src="{{ asset('images/logo.png') }}" alt=""></div>
            @endif
            <span class="badge status text-bg-{{ $event->status_color }}">{{ $event->status_label }}</span>
        </div>

        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $event->title }}</h5>
            <div class="event-meta mb-2">
                <div><i class="bi bi-calendar3"></i>{{ $event->start_at->format('d M Y, H:i') }} – {{ $event->end_at->format('d M Y, H:i') }}</div>
                <div><i class="bi bi-geo-alt-fill"></i>{{ $event->location }}@if($event->quota) · Kuota {{ $event->quota }}@endif</div>
            </div>
            <p class="event-desc">{{ $event->excerpt }}</p>

            <div class="mt-auto pt-2">
                @if($reg)
                    @if($reg->status === 'pending')
                        <span class="badge text-bg-warning">Menunggu verifikasi admin</span>
                    @elseif($reg->status === 'rejected')
                        <span class="badge text-bg-danger">Pendaftaran ditolak</span>
                    @else
                        <span class="badge text-bg-success">Diterima</span>
                        @if($reg->checked_in_at) <span class="badge text-bg-secondary">Sudah check-in</span> @endif
                        <div class="mt-2">
                            <div class="qr-box"><img src="{{ route('tickets.qr', $reg) }}" width="160" alt="QR tiket"></div>
                            <div class="small text-muted mt-1">QR juga dikirim ke email Anda.</div>
                        </div>
                    @endif
                @elseif($event->status === 'upcoming')
                    <form method="POST" action="{{ route('events.register', $event) }}">
                        @csrf <button class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Daftar Event</button>
                    </form>
                @endif
            </div>
        </div>
    </article>
</div>
