<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportChatMessage extends Model
{
    use HasFactory;

    protected $table = 'support_chat_messages';

    protected $fillable = [
        'conversation_id',
        'sender',
        'sender_id',
        'message',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function conversation()
    {
        return $this->belongsTo(SupportChatConversation::class, 'conversation_id');
    }
}
