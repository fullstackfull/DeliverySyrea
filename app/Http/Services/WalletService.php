<?php

namespace App\Http\Services;

use App\Models\MyWallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Database\Eloquent\Model;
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
            return true; 
        }

        return DB::transaction(function () use ($userId, $amount, $category, $referenceId, $referenceType, $description, $walletType) {
            $wallet = MyWallet::where('user_id', $userId)
                ->where('type', $walletType)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw new Exception('المحفظة غير موجودة أو مجمدة.');
            }

            if ($wallet->balance < $amount) {
                throw new Exception("رصيد المحفظة غير كافٍ. الرصيد الحالي: {$wallet->balance}");
            }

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

            $wallet = MyWallet::where('id', $wallet->id)->lockForUpdate()->first();

            $wallet->balance += $amount;
            $wallet->save();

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
    public function recordCodCollection(int $userId, float $amount, Model $referenceModel, string $description = null): WalletTransaction
    {
        return DB::transaction(function () use ($userId, $amount, $referenceModel, $description) {
            $wallet = MyWallet::firstOrCreate(
                [
                    'user_id' => $userId,
                    'type' => 'cod_float',
                    'currency' => 'USD',
                ],
                [
                    'balance' => 0.00,
                    'status' => 'active',
                ]
            );

            if ($wallet->status !== 'active') {
                throw new Exception('محفظة العهدات غير نشطة لهذا المستخدم.');
            }

            $wallet = MyWallet::where('id', $wallet->id)->lockForUpdate()->first();

            $wallet->balance += $amount;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'my_wallet_id'    => $wallet->id,
                'user_id'         => $userId,
                'amount'          => $amount,
                'operation_type'  => 'credit',
                'category'        => 'cod_collected',
                'reference_type'  => get_class($referenceModel),
                'reference_id'    => $referenceModel->id,
                'balance_after'   => $wallet->balance,
                'currency'        => $wallet->currency,
                'description'     => $description ?? "تحصيل نقدي من الطرد رقم {$referenceModel->id}",
            ]);

            return $transaction;
        });
    }
}