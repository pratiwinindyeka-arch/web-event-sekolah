<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('location');
            $t->dateTime('start_at');
            $t->dateTime('end_at');
            $t->unsignedInteger('quota')->nullable(); // null = tanpa batas
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('events'); }
};
