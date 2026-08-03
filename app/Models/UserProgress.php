<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $fillable = [
        'user_id',
        'weight',
        'fat_percentage',
        'muscle_mass',
        'note',
        'record_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
