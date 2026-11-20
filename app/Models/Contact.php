<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public const STATUSES = [
        'new'     => 'Mới',
        'read'    => 'Đã đọc',
        'replied' => 'Đã trả lời',
    ];

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status'];
}
