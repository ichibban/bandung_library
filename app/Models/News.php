<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'library_id', 'title', 'content', 'image', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function library()
    {
        return $this->belongsTo(Library::class);
    }
}