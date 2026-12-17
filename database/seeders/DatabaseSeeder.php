<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin desa.
     * Atur ADMIN_EMAIL dan ADMIN_PASSWORD di file .env. Jika ADMIN_PASSWORD kosong,
     * kata sandi acak dibuat dan ditampilkan sekali di terminal (segera catat dan ganti).
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@tebel.id');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            $password = Str::random(16);
            $this->command?->warn("ADMIN_PASSWORD kosong. Kata sandi acak untuk {$email}: {$password}");
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Admin Desa', 'password' => $password] // di-hash otomatis oleh cast 'hashed' pada model User
        );
    }
}
