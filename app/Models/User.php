<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;

// role & status sengaja TIDAK masuk Fillable agar tidak bisa diisi sembarangan dari form publik.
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

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin'    => 'Admin',
            'operator' => 'Operator',
            default    => 'User',
        };
    }

    /**
     * Forgot password. Karena MAIL_MAILER=log (tidak ada SMTP), link reset
     * ditulis ke storage/logs/laravel.log supaya mudah disalin saat demo.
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
