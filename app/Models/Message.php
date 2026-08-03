<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'talk_id',
        'sender_id',
        'title',
        'content',
        'massages_bit',
        'is_deleted',
    ];

    // ===== العلاقات =====

    // الرسالة تبع محادثة
    public function talk()
    {
        return $this->belongsTo(Talk::class);
    }

    // الرسالة تبع مرسل
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
