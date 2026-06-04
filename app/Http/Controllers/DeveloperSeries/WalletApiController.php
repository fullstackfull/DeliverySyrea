<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use App\Repositories\Wallet\WalletInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class WalletApiController extends Controller
{
     protected $repo;

    public function __construct(WalletInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * 1. عرض قائمة طلبات شحن المحفظة وعمليات الشحن
     */
    public function requestIndex(Request $request)
    {
        try {
            $wallets = $this->repo->get($request);
            $recharge_transactions = $this->repo->recharges($request);

            return response()->json([
                'success' => true,
                'message' => 'تم جلب البيانات بنجاح',
                'data' => [
                    'wallet_requests' => $wallets,
                    'recharge_transactions' => $recharge_transactions,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب البيانات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 2. الموافقة على طلب شحن المحفظة
     */
    public function approve($id)
    {
        try {
            $wallet = $this->repo->getFind($id);
            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'طلب الشحن غير موجود'
                ], 404);
            }

            if ($this->repo->approved($id)) {
                return response()->json([
                    'success' => true,
                    'message' => 'تمت الموافقة على طلب الشحن بنجاح',
                    'data' => $this->repo->getFind($id)
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في الموافقة على الطلب'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الموافقة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 3. رفض طلب شحن المحفظة
     */
    public function reject($id)
    {
        try {
            $wallet = $this->repo->getFind($id);
            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'طلب الشحن غير موجود'
                ], 404);
            }

            if ($this->repo->rejected($id)) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم رفض طلب الشحن بنجاح',
                    'data' => $this->repo->getFind($id)
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في رفض الطلب'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الرفض',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 4. إضافة شحن يدوي للمحفظة من قبل الأدمن (معتمدة فوراً)
     */
    public function adminstore(Request $request)
    {
        // ملاحظة: قمت بكتابة التحقق هنا مباشرة لتجاوز مشكلة في الـ FormRequest الأصلي 
        // (كان يوجد required و nullable معاً وهو خطأ منطقي في لارافيل)
        $validator = Validator::make($request->all(), [
            'merchant_id'    => ['required', 'exists:merchants,id'],
            'amount'         => ['required', 'numeric', 'gt:0'],
            'transaction_id' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            if ($this->repo->adminstore($request)) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم شحن المحفظة بنجاح'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في شحن المحفظة'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الشحن',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 5. حذف طلب شحن المحفظة
     */
    public function delete($id)
    {
        try {
            $wallet = $this->repo->getFind($id);
            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'طلب الشحن غير موجود'
                ], 404);
            }

            if ($this->repo->delete($id)) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف طلب الشحن بنجاح'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في حذف الطلب'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
