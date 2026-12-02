@extends('layouts.app')
@section('title', 'Scan Tiket')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-3">Scan Tiket</h4>
        <div id="reader" class="mb-3"></div>
        <div id="result" class="alert d-none"></div>

        <form id="manual" class="input-group">
            <input id="token" class="form-control" placeholder="Atau ketik/tempel kode tiket">
            <button class="btn btn-outline-primary">Cek</button>
        </form>
        <p class="small text-muted mt-2 mb-0">Kamera butuh HTTPS (atau localhost).</p>
    </div></div>
</div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const box = document.getElementById('result');
let busy = false;

async function submitToken(token) {
    if (busy) return;
    busy = true;
    try {
        const res = await fetch("{{ route('scan.check') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
            body: JSON.stringify({token})
        });
        const d = await res.json();
        box.className = 'alert ' + (d.ok ? 'alert-success' : 'alert-danger');
        box.innerHTML = '<strong>' + (d.ok ? '✔ ' : '✖ ') + (d.message || 'Error') + '</strong>'
            + (d.name ? '<br>' + d.name : '') + (d.event ? '<br>' + d.event : '');
    } catch (e) {
        box.className = 'alert alert-danger';
        box.textContent = 'Gagal menghubungi server.';
    }
    setTimeout(() => busy = false, 2500); // jeda agar tidak scan ganda
}

document.getElementById('manual').addEventListener('submit', e => {
    e.preventDefault();
    const t = document.getElementById('token').value.trim();
    if (t) submitToken(t);
});

new Html5Qrcode('reader')
    .start({facingMode: 'environment'}, {fps: 10, qrbox: 250}, text => submitToken(text))
    .catch(() => { box.className = 'alert alert-warning'; box.textContent = 'Kamera tidak bisa diakses. Gunakan input manual.'; });
</script>
@endpush
