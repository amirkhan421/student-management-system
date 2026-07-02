<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'type', 'is_read'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Get unread count for a user
    public static function unreadCount($userId)
    {
        return self::where('user_id', $userId)->where('is_read', false)->count();
    }
}