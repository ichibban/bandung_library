<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'library_id', 'title', 'description', 'start_date', 'end_date', 
        'event_type', 'max_participants', 'image'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function library()
    {
        return $this->belongsTo(Library::class);
    }
}