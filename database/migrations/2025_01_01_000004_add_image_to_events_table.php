<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $t) {
            $t->string('image')->nullable(); // path gambar di storage/app/public/events
        });
    }
    public function down(): void
    {
        Schema::table('events', function (Blueprint $t) { $t->dropColumn('image'); });
    }
};
