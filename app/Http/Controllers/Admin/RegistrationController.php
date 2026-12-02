<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = Registration::with('event')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->event_id, fn ($q, $v) => $q->where('event_id', $v))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'events' => Event::orderByDesc('start_at')->get(),
        ]);
    }

    public function approve(Registration $registration)
    {
        $ok = $registration->approveAndSend();

        return back()->with($ok ? 'success' : 'error', $ok
            ? "Diterima. QR code dikirim ke {$registration->email}."
            : 'Diterima, tetapi email gagal: ' . $registration->lastError);
    }

    public function reject(Registration $registration)
    {
        if ($registration->checked_in_at) {
            return back()->with('error', 'Tamu sudah check-in, tidak bisa ditolak.');
        }
        $registration->update(['status' => 'rejected', 'token' => null]);
        return back()->with('success', 'Pendaftaran ditolak.');
    }

    public function resend(Registration $registration)
    {
        abort_unless($registration->status === 'approved', 422);

        return $registration->sendTicket()
            ? back()->with('success', "QR code dikirim ulang ke {$registration->email}.")
            : back()->with('error', 'Email gagal: ' . $registration->lastError);
    }

    // ===== Tamu (ditambahkan langsung oleh admin) =====
    public function createGuest()
    {
        return view('admin.registrations.guest', [
            'events' => Event::where('end_at', '>=', now())->orderBy('start_at')->get(),
        ]);
    }

    public function storeGuest(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name'     => 'required|string|max:100',
            'email'    => 'required|email',
        ]);

        if (Registration::where('event_id', $data['event_id'])->where('email', $data['email'])->exists()) {
            return back()->withInput()->with('error', 'Email ini sudah terdaftar di event tersebut.');
        }

        $reg = Registration::create($data + ['is_guest' => true, 'status' => 'approved']);
        $ok = $reg->approveAndSend();

        return redirect()->route('admin.registrations.index')->with($ok ? 'success' : 'error', $ok
            ? "Tamu {$reg->name} ditambahkan, QR code dikirim ke email."
            : 'Tamu ditambahkan, tetapi email gagal: ' . $reg->lastError);
    }
}
