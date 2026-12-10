<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteSubmission extends Model
{
    /** @use HasFactory<\Database\Factories\WasteSubmissionFactory> */
    use HasFactory;

    public const TYPE_BOTOL = 'botol';
    public const TYPE_KALENG = 'kaleng';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const GRADES = ['A', 'B', 'C', 'D'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'waste_type',
        'quantity',
        'weight_grams',
        'weight_kg',
        'grade',
        'points_earned',
        'status',
        'verified_by',
        'verified_at',
        'notes',
    ];

    /**
     * Default attribute values for newly created submissions.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'points_earned' => 0,
        'status' => self::STATUS_PENDING,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'weight_grams' => 'integer',
            'weight_kg' => 'decimal:2',
            'points_earned' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
