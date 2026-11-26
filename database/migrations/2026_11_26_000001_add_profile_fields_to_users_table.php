<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| UAS Project Akhir — melengkapi tabel `users` bawaan Laravel supaya bisa
| dipakai untuk login (username/email), profil saya, dan peran admin.
| Migration lama TIDAK diubah; kolom baru ditambahkan lewat migration ini.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->unique()->after('name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('position', 100)->nullable()->after('password');
            $table->string('institution', 100)->nullable()->after('position');
            $table->text('bio')->nullable()->after('institution');
            $table->string('role', 20)->default('user')->after('bio');
            $table->string('status', 20)->default('aktif')->after('role');
            $table->timestamp('last_login_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn([
                'username', 'phone', 'position', 'institution',
                'bio', 'role', 'status', 'last_login_at',
            ]);
        });
    }
};
