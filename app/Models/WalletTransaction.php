<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WalletTransaction extends Model
{
   use HasFactory;

    protected $fillable = [
        'my_wallet_id',
        'user_id',
        'amount',
        'operation_type',
        'category',
        'reference_id',
        'reference_type',
        'balance_after',
        'currency',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    // العلاقة مع المحفظة
    public function MyWallet(): BelongsTo
    {
        return $this->belongsTo(MyWallet::class);
    }

    // العلاقة مع المستخدم
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة متعددة الأشكال (مع الطلبات أو أي جدول آخر)
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
