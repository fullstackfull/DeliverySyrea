<?php

namespace App\Http\Controllers\Api\V10;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Resources\v10\DeliveryChargeResource;
use App\Http\Resources\v10\ParcelLogsResource;
use App\Http\Resources\v10\ParcelResource;
use App\Imports\ParcelImport;
use App\Models\Backend\DeliveryCharge;
use App\Repositories\Merchant\MerchantInterface;
use App\Repositories\MerchantDeliveryCharge\MerchantDeliveryChargeInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Repositories\MerchantPanel\MerchantParcel\MerchantParcelInterface;
use App\Repositories\MerchantPanel\Shops\ShopsInterface;
use App\Traits\ApiReturnFormatTrait;
use Illuminate\Http\Request;
use App\Http\Requests\MerchantPanel\Parcel\StoreRequest;
use Illuminate\Support\Facades\Validator;
use App\Enums\ParcelStatus;
use App\Http\Resources\v10\StatusWiseParcelResource;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use App\Repositories\DeliveryCharge\DeliveryChargeInterface;
use App\Http\Services\WalletService;

class ParcelController extends Controller
{

    use ApiReturnFormatTrait;

    protected $merchant;
    protected $repo;
    protected $shop;
    protected $deliveryCharges;
    protected $merchantDeliveryCharges;
   protected $walletService;

    
    public function __construct( MerchantParcelInterface $repo, MerchantInterface $merchant, ShopsInterface $shop,DeliveryChargeInterface $deliveryCharges, MerchantDeliveryChargeInterface $merchantDeliveryCharges, WalletService $walletService)
    {
        $this->merchant = $merchant;
        $this->repo = $repo;
    
        $this->shop = $shop;
        $this->deliveryCharges = $deliveryCharges;
        $this->merchantDeliveryCharges = $merchantDeliveryCharges;
       $this->walletService = $walletService;

    }
    public function index(Request $request)
    {

        try {
            $userID = auth()->user()->id;
            $merchant = $this->repo->getMerchant($userID);
            $parcels = $this->repo->parcelAll($merchant->id);
            return $this->responseWithSuccess(__('parcel.title'), ['parcels'=>ParcelResource::collection($parcels)], 200);
        }catch (\Exception $exception){
            return $this->responseWithError(__('parcel.title'), [], 500);

        }
    }


    public function filter(Request $request)
    {
        try {
            $userID = auth()->user()->id;
            $merchant = $this->repo->getMerchant($userID);
            $parcels      = $this->repo->filter($merchant->id,$request);
            return $this->responseWithSuccess(__('parcel.title'), ['parcels'=>$parcels], 200);
        }catch (\Exception $exception){
            return $this->responseWithError(__('parcel.title'), [], 500);

        }
    }
public function deliveryWeight(Request $request)
{
    if ($request->category_id) {

        $deliveryCharges = DeliveryCharge::companywise()
            ->where('category_id', $request->category_id)
            ->get();

        return response()->json([
            'success' => true,
            'deliveryCharges' => $deliveryCharges
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'category_id is required'
    ], 422);
}
    public function create()
    {


        try {
            $userID = auth()->user()->id;
            $merchant = $this->repo->getMerchant($userID);
            $shops = $this->repo->getShops($merchant->id);
            $deliveryCategories = $this->repo->deliveryCategories();
            $packagings = $this->repo->packaging();
            $deliveryTypes      = $this->repo->deliveryTypes();
            $deliverycompany      = $this->repo->deliverycompany();   
            $codCharges = [];
            $i = 0;
            if(!blank($merchant)){
                foreach($merchant->cod_charges as $key => $charge){
                    $codCharges[$i]['name']       = __('merchant.'.$key);
                    $codCharges[$i]['charge']     = $charge;
                    $i++;
                }
            }

            $fragileLiquid = SettingHelper('fragile_liquid_charge');
            $deliveryCharges = DeliveryChargeResource::collection($this->merchantDeliveryCharges->getAll($merchant->id));


            return $this->responseWithSuccess(__('parcel.parcel_create'), ['delivery_company'=>$deliverycompany ,'merchant'=>$merchant,'shops'=>$shops,'deliveryCategories'=>$deliveryCategories,'deliveryCharges'=>$deliveryCharges,'codCharges'=>$codCharges,'packagings'=>$packagings, 'fragileLiquid'=>$fragileLiquid, 'deliveryTypes'=>$deliveryTypes], 200);
        }catch (\Exception $exception){
            return $this->responseWithError(__('parcel.parcel_create'), [], 500);

        }
    }

// public function store(Request $request)
// {
//     $validator = new StoreRequest();
//     $validator = Validator::make($request->all(), $validator->rules());

//     if ($validator->fails()) {
//         return $this->responseWithError(__('parcel.title'), ['message' => $validator->errors()], 422);
//     }
    
//     $userID = auth()->user()->id;
//     $merchant = $this->repo->getMerchant($userID);

//     /* new code*/
//     $calculationInfo = $this->calculateDeliveryCharge($request);
//         if ($calculationInfo) {
//         $chargeDetails = json_decode($request->chargeDetails);
//         if ($chargeDetails) {
//             $chargeDetails->deliveryChargeAmount = $calculationInfo['calculated_delivery_charge'];
//             $request->merge(['chargeDetails' => json_encode($chargeDetails)]);
//         }
//     }
//     /*end new code*/

//     if($this->repo->store($request, $merchant->id)){
//         if ($calculationInfo) {
//             return response()->json([
//                 'success' => true,
//                 'message' => __('parcel.added_msg'),
//                 'calculation' => $calculationInfo,
//                 'data' => []
//             ], 200);
//         }
        
//         return $this->responseWithSuccess(__('parcel.added_msg'), [], 200);
        
//     }else{
//         return $this->responseWithError(__('parcel.error_msg'), [], 500);
//     }
// }
// public function store(Request $request)
// {
//     $validator = new StoreRequest();
//     $validator = Validator::make($request->all(), $validator->rules());

//     if ($validator->fails()) {
//         return $this->responseWithError(__('parcel.title'), ['message' => $validator->errors()], 422);
//     }
    
//     $userID = auth()->user()->id;
//     $merchant = $this->repo->getMerchant($userID);

//     /* new code - حساب أجرة التوصيل */
//     $calculationInfo = $this->calculateDeliveryCharge($request);
//     if ($calculationInfo) {
//         $chargeDetails = json_decode($request->chargeDetails);
//         if ($chargeDetails) {
//             $chargeDetails->deliveryChargeAmount = $calculationInfo['calculated_delivery_charge'];
//             $request->merge(['chargeDetails' => json_encode($chargeDetails)]);
//         }
//     }
//     /* end new code */

//     if($this->repo->store($request, $merchant->id)){
        
//         /* new code  */
//         if ($calculationInfo) {
//             $lastParcel = \App\Models\Backend\Parcel::where('merchant_id', $merchant->id)
//                 ->latest()
//                 ->first();
            
//             if ($lastParcel) {
//                 $this->repo->statusUpdate($lastParcel->id, ParcelStatus::RECEIVED_WAREHOUSE);
//             }
//         }
//         /* end new code */
        
//         if ($calculationInfo) {
//             return response()->json([
//                 'success' => true,
//                 'message' => __('parcel.added_msg') . ' - تم تعليق الطرد لرجل التوصيل فوراً',
//                 'calculation' => $calculationInfo,
//                 'data' => []
//             ], 200);
//         }
        
//         return $this->responseWithSuccess(__('parcel.added_msg'), [], 200);
        
//     } else {
//         return $this->responseWithError(__('parcel.error_msg'), [], 500);
//     }
// }

public function store(Request $request)
{
    $validator = new StoreRequest();
    $validator = Validator::make($request->all(), $validator->rules());

    if ($validator->fails()) {
        return $this->responseWithError(__('parcel.title'), ['message' => $validator->errors()], 422);
    }
    
    $userID = auth()->user()->id;
    $merchant = $this->repo->getMerchant($userID);
    $calculationInfo = $this->calculateDeliveryCharge($request);
    if ($calculationInfo) {
        $chargeDetails = json_decode($request->chargeDetails);
        if ($chargeDetails) {
            $chargeDetails->deliveryChargeAmount = $calculationInfo['calculated_delivery_charge'];
            $request->merge(['chargeDetails' => json_encode($chargeDetails)]);
        }
    }

    DB::beginTransaction();

    try {
        if ($this->repo->store($request, $merchant->id)) {
            
            $lastParcel = \App\Models\Backend\Parcel::where('merchant_id', $merchant->id)
                ->latest()
                ->first();
            
           if ($lastParcel) {
                if ($calculationInfo) {
                    $this->repo->statusUpdate($lastParcel->id, ParcelStatus::RECEIVED_WAREHOUSE);
                }
                $codAmount = $request->input('cod_amount2', 0);
                
                if ($codAmount == 0) {
                    $lastParcel->update(['is_amount_collected' => true]);
                }
              
                $amountToDeduct = $calculationInfo['calculated_delivery_charge'] ?? 0;
                
                if ($amountToDeduct > 0) {
                    $this->walletService->deduct(
                        $userID,
                        $amountToDeduct,
                        'parcel_delivery_fee',
                        $lastParcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Parcel delivery fee discount',
                        'recharge'
                    );
                }
            }
            
            DB::commit();
            
            if ($calculationInfo) {
                return response()->json([
                    'success' => true,
                    'message' => __('parcel.added_msg'),
                    'calculation' => $calculationInfo,
                ], 200);
            }
            
            return $this->responseWithSuccess(__('parcel.added_msg'), [], 200);
            
        } else {
            DB::rollBack();
            return $this->responseWithError(__('parcel.error_msg'), [], 500);
        }
    } catch (\Exception $e) {
        DB::rollBack();
        
        if (str_contains($e->getMessage(), 'The wallet balance is insufficient')) {
            return response()->json([
                'success' => false,
                'message' => 'The wallet balance is insufficient to complete the transaction.',
            ], 402);
        }

        return $this->responseWithError($e->getMessage() ?: __('parcel.error_msg'), [], 500);
    }
}
public function calculateDelivery(Request $request)
{
    $validator = new StoreRequest();
    $validator = Validator::make($request->all(), $validator->rules());

    if ($validator->fails()) {
        return $this->responseWithError(__('parcel.title'), ['message' => $validator->errors()], 422);
    }
    
    $userID = auth()->user()->id;
    $merchant = $this->repo->getMerchant($userID);

    $calculationInfo = $this->calculateDeliveryCharge($request);

    if (!$calculationInfo) {
        return $this->responseWithError('Delivery fee could not be calculated ', [], 422);
    }

    return response()->json([
        'success' => true,
        'message' => 'The delivery fee has been successfully calculated, please review and approve.',
        'calculation' => $calculationInfo,
        
    ], 200);
}
    public function logs($id)
    {
        try {
            $parcel       = $this->repo->get($id);
            $parcelevents = $this->repo->parcelEvents($id);
            return $this->responseWithSuccess(__('parcel.parcel_logs'), ['parcel'=> new ParcelResource ($parcel),'parcelEvents'=>ParcelLogsResource::collection($parcelevents) ], 200);
        }catch (\Exception $exception){
            return $this->responseWithError(__('parcel.parcel_logs'), [], 500);

        }
    }


    public function details($id)
    {

        try {
            $parcel       = $this->repo->details($id);
            $parcelEvents = $this->repo->parcelEvents($id);
            return $this->responseWithSuccess(__('parcel.parcel_details'), ['parcel'=> new ParcelResource ($parcel),'parcelEvents'=>ParcelLogsResource::collection($parcelEvents) ], 200);
        }catch (\Exception $exception){
            return $this->responseWithError(__('parcel.parcel_details'), [], 500);

        }
    }

public function edit($id)
{
    $userID = auth()->user()->id;
    $parcel = $this->repo->get($id);
    
    /* new code */
    $companyId = $parcel->company_id;
    $companyType = \App\Models\User::where('company_id', $companyId)
        ->whereNotNull('company_type')
        ->value('company_type');
        if ($companyType == \App\Enums\CompanyType::DELIVERY) {
        $allowedStatuses = [ParcelStatus::RECEIVED_WAREHOUSE];
    } else {
        $allowedStatuses = [ParcelStatus::PENDING];
    }
    
    if (in_array($parcel->status, $allowedStatuses)) {
    /* end new code */
        
        $merchant = $this->repo->getMerchant($userID);
        $shops = $this->repo->getShops($merchant->id);
        $deliveryCategories = $this->repo->deliveryCategories();
        $deliveryCategoryCharges = $this->repo->deliveryCharges();
        $packagings = $this->repo->packaging();
        $deliveryTypes = $this->repo->deliveryTypes();
        
        $codCharges = [];
        $i = 0;
        if (!blank($merchant)) {
            foreach ($merchant->cod_charges as $key => $charge) {
                $codCharges[$i]['name'] = __('merchant.' . $key);
                $codCharges[$i]['charge'] = $charge;
                $i++;
            }
        }
        
        $fragileLiquid = SettingHelper('fragile_liquid_charge');
        $deliveryCharges = DeliveryChargeResource::collection($this->merchantDeliveryCharges->getAll($merchant->id));
        
        return $this->responseWithSuccess(
            __('parcel.parcel_edit'),
            [
                'merchant' => $merchant,
                'shops' => $shops,
                'deliveryCategories' => $deliveryCategories,
                'codCharges' => $codCharges,
                'deliveryCharges' => $deliveryCharges,
                'packagings' => $packagings,
                'fragileLiquid' => $fragileLiquid,
                'deliveryTypes' => $deliveryTypes,
                'deliveryCategoryCharges' => $deliveryCategoryCharges
            ],
            200
        );
    } else {
        return $this->responseWithError(__('parcel.edit_error_message'), [], 422);
    }
}

public function statusUpdate($id, $statusId)
{
    try {
        /* new code */
        $parcel = $this->repo->get($id);
        $companyId = $parcel->company_id;
        
        $companyType = \App\Models\User::where('company_id', $companyId)
            ->whereNotNull('company_type')
            ->value('company_type');
                if ($companyType == \App\Enums\CompanyType::DELIVERY) {
            $allowedStatuses = [
                ParcelStatus::RECEIVED_WAREHOUSE,  
                ParcelStatus::DELIVERED,             
            ];
            
            if (!in_array($statusId, $allowedStatuses)) {
                return $this->responseWithError(
                    'شركات التوصيل تسمح فقط بحالتي: معلق لرجل التوصيل أو تم التوصيل',
                    [],
                    422
                );
            }
        }
        /* end new code */
        
        $this->repo->statusUpdate($id, $statusId);
        return $this->responseWithSuccess(__('parcel.update_msg'), [], 200);
        
    } catch (\Exception $exception) {
        return $this->responseWithError(__('parcel.error_msg'), [], 500);
    }
}

    public function update(Request $request,$id)
    {

        $validator = new StoreRequest();
        $validator = Validator::make($request->all(), $validator->rules());
        if ($validator->fails()) {
            return $this->responseWithError(__('parcel.title'), ['message' => $validator->errors()], 422);
        }
        if($this->repo->update($id, $request,auth()->user()->id)){
            return $this->responseWithSuccess(__('parcel.update_msg'), [], 200);
        }else{
            return $this->responseWithError(__('parcel.error_msg'), [], 500);

        }
    }


    public function destroy($id)
    {
        try {
            $userID = auth()->user()->id;
            $parcel = $this->repo->get($id);
            if($parcel->status == ParcelStatus::PENDING){
                $this->repo->delete($id,$userID);
                return $this->responseWithSuccess(__('parcel.delete_msg'), [], 200);
            }else{
                return $this->responseWithError(__('parcel.delete_error_message'), [], 422);
            }
        }catch (\Exception $exception) {
            return $this->responseWithError(__('parcel.error_msg'), [], 500);

        }
    }

    public function parcelTrackingLogs($track_id){

        try {
            $parcelEvent = $this->repo->parcelTrack($track_id);
            if($parcelEvent):
                return $this->responseWithSuccess('Successfully parcel event founded.', $parcelEvent, 200);
            else:
                return $this->responseWithError(__('parcel.error_msg'), [], 500);
            endif;

        }catch (\Exception $e) {
            return $this->responseWithError(__('parcel.error_msg'), [], 500);
        }
    }


    public function ContactUs(Request $request){
        try {
            $data = $request->all();
            Mail::send(new ContactMail($data));
            return $this->responseWithSuccess('Successfully sended.', [],200);
        } catch (\Throwable $th) {
             return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    public function subscribe(Request $request){
        try {

           if($this->repo->subscribe($request) === true):
                return $this->responseWithSuccess('Successfully subscribed.', [],200);
           elseif($this->repo->subscribe($request) == 1):
                return $this->responseWithError('Already subscribed.', ['exists' => 'true'],200);
           endif;
        } catch (\Throwable $th) {
             return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    public function DeliveryCharges(){
        try {
                $delivery_charges = $this->deliveryCharges->allGet();
                return $this->responseWithSuccess('Successfully delviery charge found.', $delivery_charges ,200);

        } catch (\Throwable $th) {
             return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    public function statusWiseParcelList($status){
        $parcels  = $this->repo->statusWiseParcelList($status);
        return StatusWiseParcelResource::collection($parcels);
    }
public function parcelAllStatus(Request $request)
{
    $status = [];
    
    /* new code */
    $companyId = $request->company_id ?? $request->company ?? null;
    $companyType = null;
    
    if ($companyId) {
        $companyType = \App\Models\User::where('company_id', $companyId)
            ->whereNotNull('company_type')
            ->value('company_type');
    }
    
    if ($companyType == \App\Enums\CompanyType::DELIVERY) {
        $status[] = ['id' => ParcelStatus::DELIVERY_MAN_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_MAN_ASSIGN)];
        $status[] = ['id' => ParcelStatus::DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERED)];
    } else {
        $status[] = ['id' => ParcelStatus::PENDING, 'status' => __('parcelStatus.' . ParcelStatus::PENDING)];
        $status[] = ['id' => ParcelStatus::PICKUP_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::PICKUP_ASSIGN)];
        $status[] = ['id' => ParcelStatus::PICKUP_RE_SCHEDULE, 'status' => __('parcelStatus.' . ParcelStatus::PICKUP_RE_SCHEDULE)];
        $status[] = ['id' => ParcelStatus::RECEIVED_WAREHOUSE, 'status' => __('parcelStatus.' . ParcelStatus::RECEIVED_WAREHOUSE)];
        $status[] = ['id' => ParcelStatus::DELIVERY_MAN_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_MAN_ASSIGN)];
        $status[] = ['id' => ParcelStatus::DELIVERY_RE_SCHEDULE, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_RE_SCHEDULE)];
        $status[] = ['id' => ParcelStatus::RETURN_TO_COURIER, 'status' => __('parcelStatus.' . ParcelStatus::RETURN_TO_COURIER)];
        $status[] = ['id' => ParcelStatus::PARTIAL_DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::PARTIAL_DELIVERED)];
        $status[] = ['id' => ParcelStatus::DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERED)];
        $status[] = ['id' => ParcelStatus::RETURN_RECEIVED_BY_MERCHANT, 'status' => __('parcelStatus.' . ParcelStatus::RETURN_RECEIVED_BY_MERCHANT)];
    }
    /* end new code */
    
    return response()->json($status);
}
    //new code
private function calculateDeliveryCharge(Request $request): ?array
{
    $companyId = $request->company_id ?? $request->company ?? null;

    if (!$companyId) {
        return null;
    }

    $companyData = \App\Models\User::where('company_id', $companyId)
        ->whereNotNull('company_type')
        ->select('company_type', 'delivery_rate_per_km')
        ->first();

    if (!$companyData || $companyData->company_type != \App\Enums\CompanyType::DELIVERY) {
        return null;
    }

    $ratePerKm = $companyData->delivery_rate_per_km ?? 1.50;

    if (!$request->pickup_long || !$request->pickup_lat || !$request->long || !$request->lat) {
        return null;
    }

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(60)
            ->withoutVerifying()
            ->withHeaders([
                'Authorization' => env('ORS_API_KEY'),
                'Accept' => 'application/geo+json',
            ])
            ->get('https://api.openrouteservice.org/v2/directions/driving-car', [
                'start' => $request->pickup_long . ',' . $request->pickup_lat,
                'end'   => $request->long . ',' . $request->lat,
            ]);
        
        if (!$response->successful()) {
            return null;
        }
        
        $distanceMeters = $response['features'][0]['properties']['segments'][0]['distance'] ?? 0;
        $distanceKm = $distanceMeters / 1000;
        
        $calculatedDeliveryCharge = $distanceKm * $ratePerKm;
        
        return [
            'company_id' => $companyId,
            'company_type' => $companyData->company_type,
            'distance_km' => round($distanceKm, 2),
            'rate_per_km' => $ratePerKm, 
            'calculated_delivery_charge' => round($calculatedDeliveryCharge, 2),
        ];
        
    } catch (\Exception $e) {
        \Log::error('Failed to calculate delivery charge: ' . $e->getMessage());
        return null;
    }
}}