<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'password',
        'phone_number',
        'registration',
        'Reviews',
        'photo_path',
        'rating',
        'bio',
        'certificate',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'coach_id');
    }
    public function sessions()
    {
       return $this->hasMany(TrainingSession::class, 'coach_id');
    }
}
