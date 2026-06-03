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
            $merchant = $this->repo->storeApi($request);
            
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

            $result = $this->repo->updateApi($id, $request);
            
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
}
