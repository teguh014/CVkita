<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * AdminSeeder: membuat akun admin default untuk aplikasi CV-KITA.
 * Jalankan dengan: php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin default jika belum ada.
     */
    public function run(): void
    {
        // Gunakan firstOrCreate agar tidak duplikat
        User::firstOrCreate(
            ['email' => 'admin@cv-kita.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        $this->command->info('✅ Admin default berhasil dibuat:');
        $this->command->info('   Email   : admin@cv-kita.com');
        $this->command->info('   Password: password123');
    }
}
