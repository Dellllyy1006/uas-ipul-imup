<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PESERTA = 'peserta';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'points',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'points' => 'integer',
        ];
    }

    public function wasteSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class);
    }

    public function verifiedWasteSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class, 'verified_by');
    }

    public function pointRedemptions(): HasMany
    {
        return $this->hasMany(PointRedemption::class);
    }

    public function processedPointRedemptions(): HasMany
    {
        return $this->hasMany(PointRedemption::class, 'processed_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPeserta(): bool
    {
        return $this->role === self::ROLE_PESERTA;
    }
}
