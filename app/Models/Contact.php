<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public const STATUSES = [
        'unread'  => 'Chưa đọc',
        'read'    => 'Đã đọc',
        'replied' => 'Đã trả lời',
    ];

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status'];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'unread'  => 'warning text-dark',
            'read'    => 'info text-dark',
            'replied' => 'success',
            default   => 'secondary',
        };
    }
}
