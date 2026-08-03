<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'amount',
        'transaction_date',
        'transaction_type',
        'description'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }


public function wallet()
{

    return $this->belongsTo(Wallet::class, 'wallet_id');
}
}
