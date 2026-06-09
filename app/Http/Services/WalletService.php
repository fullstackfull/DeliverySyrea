<?php

namespace App\Http\Services;

use App\Models\MyWallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{
    /**
     * خصم مبلغ من محفظة المستخدم بأمان
     *
     * @param int $userId
     * @param float $amount
     * @param string $category
     * @param int|null $referenceId
     * @param string|null $referenceType
     * @param string|null $description
     * @param string $walletType 'return' أو 'recharge'
     * @return bool
     * @throws Exception
     */
    public function deduct($userId, $amount, $category, $referenceId = null, $referenceType = null, $description = null, $walletType = 'return')
    {
        if ($amount <= 0) {
            return true; // لا يوجد مبلغ للخصم
        }

        return DB::transaction(function () use ($userId, $amount, $category, $referenceId, $referenceType, $description, $walletType) {
            // 1. جلب المحفظة مع قفل الصف (Row Lock) لمنع التضارب في نفس اللحظة
            $wallet = MyWallet::where('user_id', $userId)
                ->where('type', $walletType)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw new Exception('المحفظة غير موجودة أو مجمدة.');
            }

            // 2. التحقق من كفاية الرصيد
            if ($wallet->balance < $amount) {
                throw new Exception("رصيد المحفظة غير كافٍ. الرصيد الحالي: {$wallet->balance}");
            }

            // 3. تنفيذ الخصم
            $wallet->balance -= $amount;
            $wallet->save();

            WalletTransaction::create([
                'my_wallet_id'      => $wallet->id,
                'user_id'        => $userId,
                'amount'         => $amount,
                'operation_type' => 'debit',
                'category'       => $category,
                'reference_id'   => $referenceId,
                'reference_type' => $referenceType,
                'balance_after'  => $wallet->balance,
                'currency'       => $wallet->currency,
                'description'    => $description,
            ]);

            return true;
        });
    }
    public function deposit($userId, $amount, $category, $referenceId = null, $referenceType = null, $description = null, $walletType = 'return')
    {
        if ($amount <= 0) {
            return true;
        }

        return DB::transaction(function () use ($userId, $amount, $category, $referenceId, $referenceType, $description, $walletType) {
            // جلب المحفظة أو إنشاؤها إذا لم تكن موجودة
            $wallet = MyWallet::firstOrCreate(
                [
                    'user_id' => $userId,
                    'type' => $walletType,
                    'currency' => 'USD'
                ],
                [
                    'balance' => 0.00,
                    'status' => 'active'
                ]
            );

            if ($wallet->status !== 'active') {
                throw new Exception('المحفظة مجمدة، لا يمكن الإيداع.');
            }

            // قفل الصف أثناء العملية
            $wallet = MyWallet::where('id', $wallet->id)->lockForUpdate()->first();

            // تنفيذ الإيداع
            $wallet->balance += $amount;
            $wallet->save();

            // تسجيل الحركة
            WalletTransaction::create([
                'my_wallet_id'      => $wallet->id,
                'user_id'        => $userId,
                'amount'         => $amount,
                'operation_type' => 'credit',
                'category'       => $category,
                'reference_id'   => $referenceId,
                'reference_type' => $referenceType,
                'balance_after'  => $wallet->balance,
                'currency'       => $wallet->currency,
                'description'    => $description,
            ]);

            return true;
        });
    }
}