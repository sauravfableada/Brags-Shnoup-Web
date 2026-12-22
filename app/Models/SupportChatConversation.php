<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportChatConversation extends Model
{
    use HasFactory;

    protected $table = 'support_chat_conversations';

    protected $fillable = [
        'user_id',
        'device_id',
        'title',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(SupportChatMessage::class, 'conversation_id')->orderBy('created_at', 'asc');
    }

    public function latestMessage()
    {
        return $this->hasOne(SupportChatMessage::class, 'conversation_id')->latestOfMany();
    }
}
