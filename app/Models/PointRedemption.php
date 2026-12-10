<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointRedemption extends Model
{
    /** @use HasFactory<\Database\Factories\PointRedemptionFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const MIN_POINTS = 10;
    public const POINT_STEP = 10;
    public const RUPIAH_PER_POINT = 100; // 10 poin = Rp 1.000

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'reward_name',
        'points_spent',
        'rupiah_amount',
        'status',
        'processed_by',
        'processed_at',
        'notes',
    ];

    /**
     * Default attribute values for newly created redemptions.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_PENDING,
        'rupiah_amount' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points_spent' => 'integer',
            'rupiah_amount' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public static function calculateRupiah(int $points): int
    {
        return max(0, $points) * self::RUPIAH_PER_POINT;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
