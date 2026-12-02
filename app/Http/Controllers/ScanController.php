<?php
namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index() { return view('scan.index'); }

    public function check(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $reg = Registration::with('event')->where('token', trim($request->token))->first();

        if (! $reg || $reg->status !== 'approved') {
            return response()->json(['ok' => false, 'message' => 'Tiket tidak valid.'], 404);
        }
        if ($reg->event->status === 'finished') {
            return response()->json(['ok' => false, 'message' => 'Event sudah selesai.'], 422);
        }
        if ($reg->event->status === 'upcoming') {
            return response()->json(['ok' => false, 'message' => 'Event belum dimulai.'], 422);
        }

        // update atomik: hanya berhasil kalau belum pernah check-in
        $updated = Registration::where('id', $reg->id)->whereNull('checked_in_at')
            ->update(['checked_in_at' => now(), 'checked_in_by' => auth()->id()]);

        if (! $updated) {
            return response()->json([
                'ok' => false,
                'message' => 'Tiket SUDAH DIPAKAI pada ' . $reg->fresh()->checked_in_at->format('d M Y H:i') . '.',
                'name' => $reg->name,
            ], 409);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Check-in berhasil.',
            'name' => $reg->name,
            'event' => $reg->event->title,
        ]);
    }
}
