<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use App\Models\Backend\Parcel;
class ApiMyWalletController extends Controller
{
   public function show(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $user->load([
                'rechargeWallet.transactions' => function ($query) {
                    $query->latest()->take(10);
                },
                'returnWallet.transactions' => function ($query) {
                    $query->latest()->take(10);
                },
                'codFloatWallet.transactions' => function ($query) {
                $query->latest()->take(10);
            }
            ]);

            $rechargeWallet = $user->rechargeWallet;
            $returnWallet = $user->returnWallet;
            $codFloatWallet = $user->codFloatWallet; 
            return response()->json([
                'success' => true,
                'message' => 'Wallet details retrieved successfully',
                'data' => [
                    'user_id' => $user->id,
                    'recharge_wallet' => [
                        'id' => $rechargeWallet ? $rechargeWallet->id : null,
                        'type' => 'recharge',
                        'balance' => $rechargeWallet ? (float) $rechargeWallet->balance : 0.00,
                        'currency' => $rechargeWallet ? $rechargeWallet->currency : 'USD',
                        'status' => $rechargeWallet ? $rechargeWallet->status : 'active',
                        'recent_transactions' => $rechargeWallet ? $rechargeWallet->transactions : []
                    ],
                    'return_wallet' => [
                        'id' => $returnWallet ? $returnWallet->id : null,
                        'type' => 'return',
                        'balance' => $returnWallet ? (float) $returnWallet->balance : 0.00,
                        'currency' => $returnWallet ? $returnWallet->currency : 'USD',
                        'status' => $returnWallet ? $returnWallet->status : 'active',
                        'recent_transactions' => $returnWallet ? $returnWallet->transactions : []
                    ],
                    'total_balance' => $user->getTotalBalance()
                ]
            ], 200);
         if ($user->user_type == 3) {
            $responseData['cod_float_wallet'] = [
                'id' => $codFloatWallet ? $codFloatWallet->id : null,
                'type' => 'cod_float',
                'balance' => $codFloatWallet ? (float) $codFloatWallet->balance : 0.00,
                'currency' => $codFloatWallet ? $codFloatWallet->currency : 'USD',
                'status' => $codFloatWallet ? $codFloatWallet->status : 'active',
                'recent_transactions' => $codFloatWallet ? $codFloatWallet->transactions : []
            ];
        }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving wallet details',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function transactions(Request $request, $type)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            if (!in_array($type, ['recharge', 'return'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid wallet type'
                ], 422);
            }

            $wallet = $type === 'recharge' ? $user->rechargeWallet : $user->returnWallet;

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wallet not found'
                ], 404);
            }

            $transactions = $wallet->transactions()
                ->with('reference')
                ->latest()
                ->paginate(20);

            return response()->json([
                'success' => true,
                'message' => 'Wallet transactions retrieved successfully',
                'data' => [
                    'wallet_type' => $type,
                    'wallet_id' => $wallet->id,
                    'current_balance' => (float) $wallet->balance,
                    'currency' => $wallet->currency,
                    'transactions' => $transactions
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving transactions',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
       public function getMyTransactions(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $transactions = WalletTransaction::where('user_id', $user->id)
            ->with('myWallet')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'تم جلب معاملاتك بنجاح',
            'data' => $transactions
        ], 200);
    }
}
