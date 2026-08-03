<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    protected $fillable = [
        'title', 'description', 'location', 'start_time', 'end_time', 'max_participants', 'image_path', 'status'
    ];
    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_user');
    }
}

