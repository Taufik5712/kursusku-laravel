<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Akun admin demo UAS. Aman dijalankan berulang (tidak membuat duplikat):
     *   php artisan db:seed --class=AdminSeeder
     * Login: admin / admin@kursusku.test  |  Password: Admin12345
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@kursusku.test']);
        $admin->forceFill([
            'name'        => 'Administrator KursusKu',
            'username'    => 'admin',
            'password'    => 'Admin12345', // di-hash otomatis oleh cast 'hashed'
            'position'    => 'Administrator Sistem',
            'institution' => 'KursusKu',
            'role'        => 'admin',
            'status'      => 'aktif',
        ])->save();
    }
}
