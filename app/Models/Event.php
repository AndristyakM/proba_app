<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'event_date',
        'limit',
        'image',
        'user_id',
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function isFull()
    {
        return $this->registrations()->count() >= $this->limit;
    }
}
