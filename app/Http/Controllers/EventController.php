<?php
namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Services\QrService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $filter = Event::normalizeFilter($request->query('filter'));

        return view('events.index', [
            'events' => Event::byFilter($filter)->paginate(9)->withQueryString(), // 9 = 3 baris x 3 kolom
            'filter' => $filter,
            'counts' => Event::filterCounts(),
            'regs'   => Registration::where('user_id', auth()->id())->get()->keyBy('event_id'),
        ]);
    }

    public function register(Event $event)
    {
        if ($event->status !== 'upcoming') {
            return back()->with('error', 'Pendaftaran hanya untuk event yang akan datang.');
        }

        $user = auth()->user();

        if (Registration::where('event_id', $event->id)->where('email', $user->email)->exists()) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        if ($event->quota) {
            $taken = $event->registrations()->whereIn('status', ['pending', 'approved'])->count();
            if ($taken >= $event->quota) {
                return back()->with('error', 'Kuota event sudah penuh.');
            }
        }

        Registration::create([
            'event_id' => $event->id,
            'user_id'  => $user->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'status'   => 'pending',
        ]);

        return back()->with('success', 'Pendaftaran terkirim. Menunggu verifikasi admin.');
    }

    // Gambar QR untuk ditampilkan di halaman user (hanya pemilik & sudah diterima)
    public function qr(Registration $registration)
    {
        abort_unless($registration->user_id === auth()->id() && $registration->status === 'approved', 403);

        return response(QrService::png($registration->token), 200, ['Content-Type' => 'image/png']);
    }
}
