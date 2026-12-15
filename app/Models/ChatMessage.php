<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Một tin nhắn trong phiên chat.
 *
 * @property int    $id
 * @property int    $chat_session_id
 * @property string $sender   customer | bot | staff | system
 * @property string $content
 * @property array|null $meta
 */
class ChatMessage extends Model
{
    public const SENDER_CUSTOMER = 'customer';
    public const SENDER_BOT      = 'bot';
    public const SENDER_STAFF    = 'staff';
    public const SENDER_SYSTEM   = 'system';

    protected $fillable = [
        'chat_session_id', 'sender', 'content', 'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class, 'chat_session_id');
    }

    /** Dạng dữ liệu trả về cho widget (JSON gọn). */
    public function toChatArray(): array
    {
        return [
            'id'      => $this->id,
            'sender'  => $this->sender,
            'content' => $this->content,
            'meta'    => $this->meta ?: (object) [],
            'time'    => $this->created_at?->format('H:i'),
        ];
    }
}
