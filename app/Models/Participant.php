<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo_path',
    ];

    /**
     * URL foto participant; otomatis fallback ke default avatar jika belum ada foto.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path && Storage::disk('public')->exists($this->photo_path)) {
            return asset('storage/' . ltrim($this->photo_path, '/'));
        }

        return asset('images/default-avatar.svg');
    }

    public function hasCustomPhoto(): bool
    {
        return (bool) ($this->photo_path && Storage::disk('public')->exists($this->photo_path));
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }
}
