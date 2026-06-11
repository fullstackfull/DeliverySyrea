<?php

namespace App\Repositories\Backend;

use App\Models\Backend\Merchant;
use App\Models\MyWallet;

class WalletChargeRepository
{
    /**
     * شحن محفظة الميرشنت (recharge فقط)
     * بحال ما كان عنده محفظتين، ينشئهم أولاً ثم يشحن الـ recharge
     */
    public function charge(int $merchantId, float $amount, string $transactionType, ?string $note = null): bool
    {
        $merchant = Merchant::findOrFail($merchantId);
        $userId   = $merchant->user_id;
        $currency = settings()->currency ?? 'USD';

        // تأكد إن المحفظتين موجودتين، وإلا أنشئهم
        $this->ensureWalletsExist($userId, $currency);

        // اشتغل على محفظة الـ recharge فقط
        $wallet = MyWallet::where('user_id', $userId)
                          ->where('type', 'recharge')
                          ->where('currency', $currency)
                          ->first();

        if (!$wallet) {
            return false;
        }

        if ($transactionType === 'credit') {
            $wallet->balance += $amount;
        } else {
            // لا تسمح بالرصيد السالب
            if ($wallet->balance < $amount) {
                return false;
            }
            $wallet->balance -= $amount;
        }

        return $wallet->save();
    }

    /**
     * إنشاء المحفظتين (recharge + return) إن لم تكونا موجودتين
     */
    private function ensureWalletsExist(int $userId, string $currency): void
    {
        foreach (['recharge', 'return'] as $type) {
            MyWallet::firstOrCreate(
                [
                    'user_id'  => $userId,
                    'type'     => $type,
                    'currency' => $currency,
                ],
                [
                    'balance' => 0.00,
                    'status'  => 'active',
                ]
            );
        }
    }
}
