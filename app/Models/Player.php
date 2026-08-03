<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'password',
        'photo_path',
        'level',
        'registration_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
