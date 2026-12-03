<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Akun demo Staff (Admin & Operator) untuk UAS Project Akhir 15.
     * Aman dijalankan berulang (tidak membuat duplikat):
     *   php artisan db:seed --class=AdminSeeder
     *
     * Admin    : admin / admin@kursusku.test       | Password: Admin12345
     * Operator : operator / operator@kursusku.test | Password: Operator12345
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@kursusku.test']);
        $admin->forceFill([
            'name'        => 'Administrator KursusKu',
            'username'    => 'admin',
            'password'    => 'Admin12345',
            'position'    => 'Administrator Sistem',
            'institution' => 'KursusKu',
            'role'        => 'admin',
            'status'      => 'aktif',
        ])->save();

        $operator = User::firstOrNew(['email' => 'operator@kursusku.test']);
        $operator->forceFill([
            'name'        => 'Operator KursusKu',
            'username'    => 'operator',
            'password'    => 'Operator12345',
            'position'    => 'Staff Operator Akademik',
            'institution' => 'KursusKu',
            'role'        => 'operator',
            'status'      => 'aktif',
        ])->save();
    }
}
