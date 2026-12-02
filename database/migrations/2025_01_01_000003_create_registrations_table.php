<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('email');
            $t->boolean('is_guest')->default(false);      // true = tamu yang ditambah admin
            $t->string('status')->default('pending');     // pending | approved | rejected
            $t->string('token', 64)->nullable()->unique(); // isi QR code
            $t->timestamp('emailed_at')->nullable();
            $t->timestamp('checked_in_at')->nullable();
            $t->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['event_id', 'email']);
        });
    }
    public function down(): void { Schema::dropIfExists('registrations'); }
};
