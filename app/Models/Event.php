<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'date', 'time', 
        'location', 'image', 'max_visitors', 'is_active'
    ];
}