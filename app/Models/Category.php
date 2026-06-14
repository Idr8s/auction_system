<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'status',
    ];

    public function auctions()
    {
        return $this->hasMany(Auction::class);
    }

    public function activeAuctions()
    {
        return $this->hasMany(Auction::class)->where('status', 'active');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
