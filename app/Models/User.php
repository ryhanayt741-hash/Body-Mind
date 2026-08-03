<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Wallet;
use App\Models\Block;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Subscription;
use App\Models\HealthInfo;
use App\Models\TrainingSession;
use App\Models\Program;
use App\Models\Workout;
use App\Models\Rating;
use App\Models\PrivateCoach;
use App\Models\Talk;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'gender',
        'dob',
        'type',
        'photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function blockedUsers()
    {
        return $this->hasMany(Block::class, 'blocker_id');
    }

    public function blockedByUsers()
    {
        return $this->hasMany(Block::class, 'blocked_id');
    }
    public function progress()
    {
        return $this->hasMany(UserProgress::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'player_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function healthInfo()
    {
        return $this->hasMany(HealthInfo::class);
    }


    public function trainingSessions()
    {
        return $this->belongsToMany(TrainingSession::class, 'user_sessions');
    }


    public function programs()
    {
       return $this->belongsToMany(Program::class, 'user_programs')
        ->withPivot('expiry_date');
    }

    public function favoriteWorkouts()
    {
       return $this->belongsToMany(Workout::class, 'user_workout_favorites');
    }


    public function ratings()
    {
       return $this->hasMany(Rating::class, 'player_id');
    }


    public function privateCoach()
    {
       return $this->hasOne(PrivateCoach::class, 'player_id');
    }


    public function talks()
    {
       return $this->hasMany(Talk::class, 'player_id');
    }


    public function hiddenAnnouncements()
    {
       return $this->belongsToMany(Announcement::class, 'hidden_announcements');
    }


    public function registeredEvents()
    {
       return $this->belongsToMany(Event::class, 'event_user');
    }

}
