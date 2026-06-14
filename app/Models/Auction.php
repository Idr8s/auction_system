<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'images',
        'starting_price',
        'reserve_price',
        'current_price',
        'bid_increment',
        'status',
        'rejection_reason',
        'start_time',
        'end_time',
        'winner_id',
        'winner_bid_id',
        'total_bids',
        'views',
        'condition',
        'location',
    ];

    protected $casts = [
        'images'       => 'array',
        'start_time'   => 'datetime',
        'end_time'     => 'datetime',
        'starting_price' => 'decimal:2',
        'reserve_price'  => 'decimal:2',
        'current_price'  => 'decimal:2',
        'bid_increment'  => 'decimal:2',
    ];

    // ---- Relationships ----
    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class)->orderByDesc('amount');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function winnerBid()
    {
        return $this->belongsTo(Bid::class, 'winner_bid_id');
    }

    public function watchers()
    {
        return $this->belongsToMany(User::class, 'auction_watchers')->withTimestamps();
    }

    // ---- Scopes ----
    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('end_time', '>', now());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // ---- Helpers ----
    public function isExpired(): bool
    {
        return $this->end_time && $this->end_time->isPast();
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && !$this->isExpired();
    }

    public function timeLeft(): string
    {
        if (!$this->end_time || $this->isExpired()) {
            return 'Ended';
        }
        $diff = now()->diff($this->end_time);
        if ($diff->days > 0) {
            return $diff->days . 'd ' . $diff->h . 'h';
        }
        if ($diff->h > 0) {
            return $diff->h . 'h ' . $diff->i . 'm';
        }
        return $diff->i . 'm ' . $diff->s . 's';
    }

    public function minimumBid(): float
    {
        return (float) $this->current_price + (float) $this->bid_increment;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function firstImage(): ?string
    {
        if ($this->images && count($this->images) > 0) {
            return $this->images[0];
        }
        return null;
    }
}
