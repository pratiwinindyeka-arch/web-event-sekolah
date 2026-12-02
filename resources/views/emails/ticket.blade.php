<div style="font-family: Arial, sans-serif; max-width: 480px;">
    <p>Halo {{ $registration->name }},</p>
    <p>Pendaftaran Anda untuk <strong>{{ $registration->event->title }}</strong> telah <strong>diterima</strong>.</p>
    <p>
        Waktu: {{ $registration->event->start_at->format('d M Y H:i') }} – {{ $registration->event->end_at->format('d M Y H:i') }}<br>
        Lokasi: {{ $registration->event->location }}
    </p>
    <p>Tunjukkan QR code ini kepada petugas di pintu masuk:</p>
    <p><img src="{{ $message->embedData($qrPng, 'qr-inline.png', 'image/png') }}" width="250" alt="QR Tiket"></p>
    <p style="color:#666; font-size:12px;">QR berlaku satu kali. Jangan dibagikan ke orang lain.</p>
</div>
