<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthInfo extends Model
{
    protected $table = 'health_info';
    protected $fillable = [
        'user_id',
        'weight',
        'height',
        'record_date',
        'note',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
