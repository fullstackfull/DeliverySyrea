<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class MyWallet extends Model
{
   use HasFactory;
protected $table = 'my_wallets';
    protected $fillable = [
        'user_id',
        'type',
        'currency',
        'balance',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
    public static function getReturnWallet($userId, $currency = 'USD')
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'type' => 'return', 'currency' => $currency],
            ['balance' => 0.00, 'status' => 'active']
        );
    }

    public static function getRechargeWallet($userId, $currency = 'USD')
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'type' => 'recharge', 'currency' => $currency],
            ['balance' => 0.00, 'status' => 'active']
        );
    }
    public static function getProfitsWallet($userId, $currency = 'USD')
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'type' => 'profits', 'currency' => $currency],
            ['balance' => 0.00, 'status' => 'active']
        );
    }

    public static function getCostsWallet($userId, $currency = 'USD')
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'type' => 'costs', 'currency' => $currency],
            ['balance' => 0.00, 'status' => 'active']
        );
    }
}
