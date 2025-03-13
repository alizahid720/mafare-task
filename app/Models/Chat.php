<?php

namespace OGame\Models;

use Illuminate\Database\Eloquent\Model;
use OGame\Models\User;

class Chat extends Model
{
    protected $fillable = [
        'user_id', 'message_type', 'recipient_id', 'message'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
