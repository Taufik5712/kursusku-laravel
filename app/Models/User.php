<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Log;

// role & status sengaja TIDAK masuk Fillable agar tidak bisa diisi dari form.
#[Fillable(['name', 'username', 'email', 'password', 'phone', 'position', 'institution', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed', // password otomatis di-hash (bcrypt)
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Forgot password. Karena MAIL_MAILER=log (tidak ada SMTP), link reset
     * ditulis ke storage/logs/laravel.log supaya mudah disalin saat demo.
     * Jika nanti memakai SMTP sungguhan, email dikirim seperti biasa.
     */
    public function sendPasswordResetNotification($token): void
    {
        if (config('mail.default') === 'log') {
            $url = route('password.reset', ['token' => $token, 'email' => $this->email]);
            Log::info('LINK RESET PASSWORD untuk ' . $this->email . ': ' . $url);
            return;
        }

        $this->notify(new ResetPassword($token));
    }
}
