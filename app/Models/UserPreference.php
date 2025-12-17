<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'favorite_categories', 
        'favorite_vibes', 'favorite_facilities'
    ];

    protected $casts = [
        'favorite_categories' => 'array',
        'favorite_vibes' => 'array',
        'favorite_facilities' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}