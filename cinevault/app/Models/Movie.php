<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'genre_id',
        'price',
        'available_copies',
        'release_date',
        'poster_url',
        'director',
        'cast',
        'duration',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }
}