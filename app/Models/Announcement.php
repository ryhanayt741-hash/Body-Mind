<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'image_path',
        'status',
    ];

  
    public function user()
    {
       return $this->belongsTo(User::class);
    }

    public function hiddenByUsers()
    {
       return $this->belongsToMany(User::class, 'hidden_announcements');
    }
}
