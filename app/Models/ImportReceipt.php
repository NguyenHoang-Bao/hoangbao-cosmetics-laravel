<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportReceipt extends Model
{
    protected $fillable = ['receipt_code', 'supplier_id', 'user_id', 'total_cost', 'note'];

    protected $casts = [
        'total_cost' => 'integer',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** Nhân viên lập phiếu (cột user_id) */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Khóa ngoại trong bảng chi tiết là receipt_id */
    public function details(): HasMany
    {
        return $this->hasMany(ImportReceiptDetail::class, 'receipt_id');
    }
}
