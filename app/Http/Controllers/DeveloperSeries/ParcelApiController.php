<?php

namespace App\Http\Controllers\DeveloperSeries;
use App\Models\Backend\Parcel;
use App\Enums\ParcelStatus;
use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Backend\DeliveryCharge;
use App\Models\Backend\Hub;
use App\Models\Backend\Merchant;
use App\Models\Backend\MerchantDeliveryCharge;
use App\Models\Backend\ParcelEvent;
use App\Models\MerchantShops;
use App\Models\User;
use App\Repositories\DeliveryMan\DeliveryManInterface;
use App\Repositories\Hub\HubInterface;
use App\Repositories\Merchant\MerchantInterface;
use App\Repositories\MerchantPanel\Shops\ShopsInterface;
//use App\Repositories\Parcel\ParcelInterface;
use App\Repositories\MerchantPanel\MerchantParcel\MerchantParcelInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ParcelApiController extends Controller
{
    protected $merchant;
    protected $repo;
    protected $shop;
    protected $deliveryman;
    protected $hub;

    public function __construct(
        MerchantParcelInterface $repo,
        MerchantInterface $merchant,
        ShopsInterface $shop,
        DeliveryManInterface $deliveryman,
        HubInterface $hub
    ) {
        $this->merchant    = $merchant;
        $this->repo        = $repo;
        $this->shop        = $shop;
        $this->deliveryman = $deliveryman;
        $this->hub         = $hub;
    }

  
//     public function index(Request $request)
//     {
//         try {
//             $parcels = $this->repo->all();
            
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Parcels retrieved successfully',
//                 'data' => [
//                     'parcels' => $parcels,
//                 ]
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to retrieve parcels',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     public function filter(Request $request)
//     {
//         try {
//             $parcels = $this->repo->filter($request);
            
//             if ($parcels) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Filtered parcels retrieved',
//                     'data' => [
//                         'parcels' => $parcels,
//                        // 'parcelsPrint' => $this->repo->filterPrint($request),
//                         //'deliverymans' => $this->deliveryman->all(),
//                         //'hubs' => $this->hub->all()
//                     ]
//                 ], 200);
//             }

//             return response()->json([
//                 'success' => false,
//                 'message' => 'No parcels found'
//             ], 404);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Filter failed',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }
// public function store(StoreRequest $request)
// {
//     try {
//        $merchant = Merchant::find($request->merchant_id);
        
//         $result = $this->repo->store($request, $merchant->id);
        
//         if ($result === true) {
//             return $this->responseWithSuccess(__('parcel.added_msg'), [], 200);
//         } else {
//             // إذا أرجع الـ Repository رسالة خطأ نصية
//             $errorMsg = is_string($result) ? $result : __('parcel.error_msg');
//             return $this->responseWithError($errorMsg, [], 500);
//         }
//     } catch (\Exception $e) {
//         \Log::error('Parcel Store API Error: ' . $e->getMessage());
//         return $this->responseWithError(__('parcel.error_msg'), [], 500);
//     }
// }
//     /**
//      * تفاصيل الطرد
//      */
//     public function details($id)
//     {
//         try {
//             $parcel = $this->repo->details($id);
//             $parcelEvents = ParcelEvent::where('parcel_id', $id)
//                 ->orderBy('created_at', 'desc')
//                 ->get();

//             return response()->json([
//                 'success' => true,
//                 'data' => [
//                     'parcel' => $parcel,
//                     'events' => $parcelEvents
//                 ]
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Parcel not found',
//                 'error' => $e->getMessage()
//             ], 404);
//         }
//     }

//     /**
//      * سجل حركة الطرد
//      */
//     public function logs($id)
//     {
//         try {
//             $parcel = $this->repo->get($id);
//             $parcelEvents = $this->repo->parcelEvents($id);

//             return response()->json([
//                 'success' => true,
//                 'data' => [
//                     'parcel' => $parcel,
//                     'events' => $parcelEvents
//                 ]
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Parcel not found',
//                 'error' => $e->getMessage()
//             ], 404);
//         }
//     }

//     /**
//      * جلب البيانات لتعديل الطرد
//      */
//     public function edit($id)
//     {
//         try {
//             $parcel = $this->repo->get($id);
//             $merchant = $this->merchant->get($parcel->merchant_id);
//             $shops = $this->shop->all($parcel->merchant_id);
//             $deliveryCharges = DeliveryCharge::companywise()
//                 ->where('category_id', $parcel->category_id)
//                 ->get();

//             return response()->json([
//                 'success' => true,
//                 'data' => [
//                     'parcel' => $parcel,
//                     'merchant' => $merchant,
//                     'shops' => $shops,
//                     'deliveryCharges' => $deliveryCharges,
//                     'deliveryCategories' => $this->repo->deliveryCategories(),
//                     'deliveryCategoryCharges' => $this->repo->deliveryCharges(),
//                     'packagings' => $this->repo->packaging(),
//                     'deliveryTypes' => $this->repo->deliveryTypes()
//                 ]
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Parcel not found',
//                 'error' => $e->getMessage()
//             ], 404);
//         }
//     }

//     /**
//      * تحديث الطرد
//      */
//     public function update(Request $request, $id)
//     {
//         $validator = Validator::make($request->all(), [
//             'recipient_name' => 'required|string|max:255',
//             'recipient_phone' => 'required|string',
//             'recipient_address' => 'required|string',
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed',
//                 'errors' => $validator->errors()
//             ], 422);
//         }

//         try {
//             if ($this->repo->update($id, $request)) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Parcel updated successfully'
//                 ], 200);
//             }

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to update parcel'
//             ], 500);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Error updating parcel',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * حذف الطرد
//      */
//     public function destroy($id)
//     {
//         try {
//             $this->repo->delete($id);
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Parcel deleted successfully'
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to delete parcel',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * تحديث حالة الطرد
//      */
//     public function statusUpdate($id, $status_id)
//     {
//         try {
//             $this->repo->statusUpdate($id, $status_id);
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Parcel status updated successfully'
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to update status',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * البحث عن الطرود
//      */
//     public function search(Request $request)
//     {
//         try {
//             $parcels = $this->repo->search($request);
//             return response()->json([
//                 'success' => true,
//                 'data' => $parcels
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Search failed',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * جلب بيانات التاجر
//      */
//     public function getMerchant(Request $request)
//     {
//         try {
//             $search = $request->search;
            
//             if ($request->searchQuery == 'true') {
//                 if ($search == '') {
//                     return response()->json([], 200);
//                 }
                
//                 $merchants = Merchant::companywise()
//                     ->where('status', Status::ACTIVE)
//                     ->orderby('business_name', 'asc')
//                     ->select('id', 'business_name', 'vat')
//                     ->where('business_name', 'like', '%' . $search . '%')
//                     ->limit(10)
//                     ->get();

//                 $response = [];
//                 foreach ($merchants as $merchant) {
//                     $response[] = [
//                         'id' => $merchant->id,
//                         'text' => $merchant->business_name
//                     ];
//                 }
                
//                 return response()->json($response, 200);
//             } else {
//                 $merchant = Merchant::find($search);
                
//                 if (!$merchant) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Merchant not found'
//                     ], 404);
//                 }

//                 return response()->json([
//                     'vat' => $merchant->vat ?? 0,
//                     'cod_charges' => $merchant->cod_charges
//                 ], 200);
//             }
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to fetch merchant',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * جلب فروع التاجر
//      */
//     public function merchantShops(Request $request)
//     {
//         try {
//             if ($request->id && $request->shop == 'true') {
//                 $merchantShops = [];
//                 $merchantShop = MerchantShops::where([
//                     'merchant_id' => $request->id,
//                     'default_shop' => Status::ACTIVE
//                 ])->first();
                
//                 $merchantShops[] = $merchantShop;
//                 $merchantShopArray = MerchantShops::where([
//                     'merchant_id' => $request->id,
//                     'default_shop' => Status::INACTIVE
//                 ])->get();
                
//                 if (!blank($merchantShopArray)) {
//                     foreach ($merchantShopArray as $shop) {
//                         $merchantShops[] = $shop;
//                     }
//                 }

//                 return response()->json($merchantShops, 200);
//             } else {
//                 $merchantShop = MerchantShops::find($request->id);
                
//                 if ($merchantShop) {
//                     return response()->json($merchantShop, 200);
//                 }
                
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Shop not found'
//                 ], 404);
//             }
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to fetch shops',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * حساب رسوم التوصيل
//      */
//     public function deliveryCharge(Request $request)
//     {
//         try {
//             if ($request->merchant_id && $request->category_id && $request->weight != '0' && $request->delivery_type_id) {
//                 $charges = MerchantDeliveryCharge::where([
//                     'merchant_id' => $request->merchant_id,
//                     'category_id' => $request->category_id,
//                     'weight' => $request->weight
//                 ])->first();

//                 if (blank($charges)) {
//                     $charges = DeliveryCharge::where(['category_id' => $request->category_id])->first();
//                 }
//             } else {
//                 $charges = MerchantDeliveryCharge::where([
//                     'merchant_id' => $request->merchant_id,
//                     'category_id' => $request->category_id,
//                     'weight' => $request->weight
//                 ])->first();
                
//                 if (blank($charges)) {
//                     $charges = DeliveryCharge::where(['category_id' => $request->category_id])->first();
//                 }
//             }

//             if (!blank($charges)) {
//                 $chargeAmount = match ($request->delivery_type_id) {
//                     '1' => $charges->same_day,
//                     '2' => $charges->next_day,
//                     '3' => $charges->sub_city,
//                     '4' => $charges->outside_city,
//                     default => 0
//                 };

//                 return response()->json([
//                     'success' => true,
//                     'charge' => $chargeAmount
//                 ], 200);
//             }

//             return response()->json([
//                 'success' => true,
//                 'charge' => 0
//             ], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to calculate delivery charge',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }

//     /**
//      * جلب أوزان التوصيل
//      */
//     public function deliveryWeight(Request $request)
//     {
//         try {
//             if ($request->category_id) {
//                 $deliveryCharges = DeliveryCharge::companywise()
//                     ->where('category_id', $request->category_id)
//                     ->get();

//                 return response()->json($deliveryCharges, 200);
//             }

//             return response()->json([], 200);
//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to update priority',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
   // }

    }