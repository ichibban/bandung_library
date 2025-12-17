<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Library extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'address', 'latitude', 'longitude',
        'phone', 'email', 'website', 'opening_hours', 'facilities', 'vibes', 
        'image', 'is_active'
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'facilities' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    public function books()
    {
        return $this->hasMany(LibraryBook::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function visits()
    {
        return $this->hasMany(LibraryVisit::class);
    }
}