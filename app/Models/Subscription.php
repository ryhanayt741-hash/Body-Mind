<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubscriptionHistory;

class Subscription extends Model
{ 
    protected $fillable = [
        'player_id',
        'coach_id',
        'trainer_id',
        'order_date',
        'start_date',
        'end_date',
        'state',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }
    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
    public function history()
    {
        return $this->hasMany(SubscriptionHistory::class);
    }
}
