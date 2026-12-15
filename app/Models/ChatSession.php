<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Một phiên chat của khách với chatbot.
 *
 * @property int         $id
 * @property string      $token
 * @property int|null    $user_id
 * @property string      $status
 * @property \Illuminate\Support\Carbon|null $last_message_at
 */
class ChatSession extends Model
{
    public const STATUS_BOT     = 'bot';
    public const STATUS_WAITING = 'waiting';
    public const STATUS_HUMAN   = 'human';
    public const STATUS_CLOSED  = 'closed';

    protected $fillable = [
        'token', 'user_id', 'status', 'last_message_at',
    ];

    /** Giá trị mặc định ngay trên model để không phụ thuộc việc refresh sau insert */
    protected $attributes = [
        'status' => self::STATUS_BOT,
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (ChatSession $session) {
            if (blank($session->token)) {
                $session->token = Str::random(48);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /** Thêm 1 tin nhắn vào phiên và cập nhật mốc tin cuối. */
    public function addMessage(string $sender, string $content, array $meta = []): ChatMessage
    {
        $message = $this->messages()->create([
            'sender'  => $sender,
            'content' => $content,
            'meta'    => $meta ?: null,
        ]);

        $this->forceFill(['last_message_at' => $message->created_at])->saveQuietly();

        return $message;
    }
}
