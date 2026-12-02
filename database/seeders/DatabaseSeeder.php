<?php
namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin',   'email' => 'admin@example.com',   'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Petugas', 'email' => 'petugas@example.com', 'password' => 'password', 'role' => 'petugas']);
        User::create(['name' => 'User Demo', 'email' => 'user@example.com',  'password' => 'password', 'role' => 'user']);

        Event::create(['title' => 'Workshop Laravel', 'description' => 'Belajar Laravel dari nol.', 'location' => 'Aula Utama',
            'start_at' => now()->subHour(), 'end_at' => now()->addHours(3), 'quota' => 50]);
        Event::create(['title' => 'Seminar Teknologi', 'description' => 'Tren teknologi terbaru.', 'location' => 'Gedung B',
            'start_at' => now()->addDays(7), 'end_at' => now()->addDays(7)->addHours(4), 'quota' => 100]);
        Event::create(['title' => 'Gathering Komunitas', 'description' => 'Acara tahun lalu.', 'location' => 'Taman Kota',
            'start_at' => now()->subDays(10), 'end_at' => now()->subDays(10)->addHours(3)]);
    }
}
