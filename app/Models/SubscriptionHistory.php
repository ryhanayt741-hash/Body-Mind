<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionHistory extends Model
{
    protected $fillable = [
        'subscription_id',
        'player_id',
        'payment_details',
        'payment_amount',
    ];
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
    public function playerer()
    {
        return $this->belongsTo(User::class, 'playerer_id');
    }
}

