<?php
namespace App\Models;

use App\Mail\TicketMail;
use App\Services\QrService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Registration extends Model
{
    protected $fillable = ['event_id', 'user_id', 'name', 'email', 'is_guest', 'status', 'token',
        'emailed_at', 'checked_in_at', 'checked_in_by'];
    protected $casts = ['is_guest' => 'boolean', 'emailed_at' => 'datetime', 'checked_in_at' => 'datetime'];

    public ?string $lastError = null;

    public function event() { return $this->belongsTo(Event::class); }
    public function user()  { return $this->belongsTo(User::class); }

    /** Terima pendaftaran: buat token QR lalu kirim email. Return false jika email gagal. */
    public function approveAndSend(): bool
    {
        $this->update(['status' => 'approved', 'token' => $this->token ?: Str::random(40)]);
        return $this->sendTicket();
    }

    public function sendTicket(): bool
    {
        try {
            $png = QrService::png($this->token);
            Mail::to($this->email)->send(new TicketMail($this->load('event'), $png));
            $this->update(['emailed_at' => now()]);
            return true;
        } catch (\Throwable $e) {
            report($e);
            $this->lastError = get_class($e) . ': ' . $e->getMessage();
            return false;
        }
    }
}
