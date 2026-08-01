<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Merchant\StoreRequest;
use App\Http\Requests\Merchant\UpdateRequest;
use App\Http\Resources\DeveloperSeries\MerchantResource;
use App\Repositories\Merchant\MerchantInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\UserSecret;
use App\Models\User; // عدل المسار حسب مكان موديل User في مشروعك
use App\Models\MyWallet;
class MarchantApiController extends Controller
{
    protected $repo;

    public function __construct(MerchantInterface $repo)
    {
        $this->repo = $repo;
    }
     public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $merchants = $this->repo->all(); 
            
            return response()->json([
                'success' => true,
                'data' => MerchantResource::collection($merchants),
                'meta' => [
                    'total' => $merchants->count(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب البيانات',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $merchant = $this->repo->get($id);
            
            if (!$merchant) {
                return response()->json([
                    'success' => false,
                    'message' => 'التاجر غير موجود'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new MerchantResource($merchant)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function store(StoreRequest $request)
    {
        try {
            $merchant = $this->repo->store($request);
            
            if ($merchant) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إنشاء التاجر بنجاح',
                    'data' => new MerchantResource($merchant)
                ], 201);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في إنشاء التاجر'
            ], 500);
        } catch (\Exception $e) {
      DB::rollBack();
        \Log::error('Merchant Store Error', [
        'message' => $e->getMessage(),
        'line' => $e->getLine(),
        'file' => $e->getFile(),
      ]);
    
     return false;
          }
    }

    public function update($id, UpdateRequest $request)
    {
        try {
            $merchant = $this->repo->get($id);
            
            if (!$merchant) {
                return response()->json([
                    'success' => false,
                    'message' => 'التاجر غير موجود'
                ], 404);
            }

            $result = $this->repo->update($id, $request);
            
            if ($result) {
                $updatedMerchant = $this->repo->get($id);
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث التاجر بنجاح',
                    'data' => new MerchantResource($updatedMerchant)
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في التحديث'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $merchant = $this->repo->get($id);
            
            if (!$merchant) {
                return response()->json([
                    'success' => false,
                    'message' => 'التاجر غير موجود'
                ], 404);
            }

            if (method_exists($merchant, 'parcels') && $merchant->parcels()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف التاجر لوجود طرود مرتبطة به'
                ], 400);
            }

            if ($this->repo->delete($id)) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف التاجر بنجاح'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل في الحذف'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }


    public function changeStatus($id)
    {
        try {
            $merchant = $this->repo->get($id);
            
            if (!$merchant) {
                return response()->json([
                    'success' => false,
                    'message' => 'التاجر غير موجود'
                ], 404);
            }

            $newStatus = $merchant->status == 1 ? 0 : 1;
            $merchant->status = $newStatus;
        $merchant->save();
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الحالة بنجاح',
                'data' => [
                    'id' => $merchant->id,
                    'status' => $newStatus,
                    'status_text' => $newStatus == 1 ? 'نشط' : 'معطل'
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function verifySecurityId(Request $request)
{
    $validator = Validator::make($request->all(), [
        'security_id' => 'required|string|min:10|max:255', 
        'platform'    => 'required|string|in:woocommerce,salla,storesyria',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'بيانات التحقق غير صالحة',
            'errors' => $validator->errors()
        ], 422);
    }
    $securityId = trim($request->input('security_id'));
    $platform   = trim($request->input('platform'));
    $secrets = UserSecret::where('secret_type', $platform)->get();
    $matchedRecord = null;
    foreach ($secrets as $record) {
        if (trim($record->secret) === $securityId) {
            $matchedRecord = $record;
            break; 
        }
    }
    if (!$matchedRecord) {
        return response()->json([
            'success' => false,
            'message' => 'بيانات المصادقة غير صحيحة (اسم المنصة أو المفتاح خطأ)'
        ], 403);
    }
    $user = User::find($matchedRecord->user_id);
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'المستخدم المرتبط بهذا المفتاح غير موجود'
        ], 404);
    }
    $merchant =User::where('id', $user->id)
        ->where('company_id', 3)
        ->where('status', 1)
        ->first();

    if (!$merchant) {
        return response()->json([
            'success' => false,
            'message' => 'هذا الحساب غير مرتبط بتاجر نشط في الشركة المحددة (Company 3)'
        ], 403);
    }
      $wallet = MyWallet::firstOrCreate(
            [
                'user_id'  => $user->id,
                'type'     => 'recharge',
                'currency' => 'USD', // تأكد أن هذا يطابق ما تستخدمه في قاعدة البيانات (USD أو usd)
            ],
            [
                'balance'  => 0.00, // القيمة الافتراضية عند الإنشاء
            ]
        );
    return response()->json([
        'success' => true,
        'message' => 'تم التحقق بنجاح',
        'data' => [
            'merchant_id'   => $merchant->id,
            'user_id'       => $user->id,
            'security_id'   => $matchedRecord->secret,
            'platform'      => $platform,
            'business_name' => $merchant->business_name,
            'company_id'    => $merchant->company_id,
            'status'        => 'Active',
            'current_balance' => $merchant->current_balance,
           // 'wallet_balance'  => $merchant->wallet_balance,
           'wallet_balance' => (float) $wallet->balance,
        ]
    ], 200);
}
}
