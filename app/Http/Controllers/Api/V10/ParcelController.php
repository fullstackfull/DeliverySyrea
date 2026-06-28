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
use App\Http\Resources\DeveloperSeries\ParcelLogResource;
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
/*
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
                    $lastParcel->update([
                        'calculate_delivery_charge' => $calculationInfo['calculated_delivery_charge']
                    ]);
                    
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
                
                $companyOwner = \App\Models\User::where('company_id', $lastParcel->company_id)
                        ->where('company_owner', 1)
                        ->first();
                    
                    if ($companyOwner) {
                        $this->walletService->deposit(
                            $companyOwner->id,
                            $amountToDeduct,
                            'parcel_delivery_fee',
                            $lastParcel->id,
                            \App\Models\Backend\Parcel::class,
                            'Parcel delivery fee from merchant #' . $userID,
                            'return'
                        );
                    }}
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
}*/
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

    // ========== التحقق من رصيد التاجر قبل الخصم ==========
    $amountToDeduct = $calculationInfo['calculated_delivery_charge'] ?? 0;
    
    if ($amountToDeduct > 0) {
        // جلب محفظة الشحن الخاصة بالتاجر
        $merchantWallet = \App\Models\MyWallet::where('user_id', $userID)
            ->where('type', 'recharge')
            ->where('currency', 'USD')
            ->first();
        
        // التحقق من وجود المحفظة ورصيدها
        if (!$merchantWallet || $merchantWallet->balance < $amountToDeduct) {
            $currentBalance = $merchantWallet ? $merchantWallet->balance : 0;
            
            return response()->json([
                'success' => false,
                'message' => 'Insufficient wallet balance. Required: ' . number_format($amountToDeduct, 2) . ', Available: ' . number_format($currentBalance, 2),
                'required_amount' => $amountToDeduct,
                'available_balance' => $currentBalance,
            ], 402);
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
                    $lastParcel->update([
                        'calculate_delivery_charge' => $calculationInfo['calculated_delivery_charge']
                    ]);
                    
                    $this->repo->statusUpdate($lastParcel->id, ParcelStatus::RECEIVED_WAREHOUSE);
                }
                
                $codAmount = $request->input('cod_amount2', 0);
                if ($codAmount == 0) {
                    $lastParcel->update(['is_amount_collected' => true]);
                }
                
                // ========== المبلغ الكلي للخصم من التاجر ==========
                if ($amountToDeduct > 0) {
                    // 1️⃣ خصم المبلغ الكامل من محفظة التاجر (recharge)
                    $this->walletService->deduct(
                        $userID,
                        $amountToDeduct,
                        'parcel_delivery_fee',
                        $lastParcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Parcel delivery fee',
                        'recharge'
                    );
                    
                    // ========== جلب صاحب الشركة ==========
                    $companyOwner = \App\Models\User::where('company_id', $lastParcel->company_id)
                        ->where('company_owner', 1)
                        ->first();
                    
                    if ($companyOwner) {
                        // 2️⃣ حساب النسب من تكلفة التوصيل
                        $companyPercentage = $companyOwner->company_percentage ?? 0;
                        $workerPercentage = $companyOwner->delivery_worker_percentage ?? 0;
                        
                        // مبلغ نسبة الشركة
                        $companyAmount = round(($amountToDeduct * $companyPercentage) / 100, 2);
                        
                        // مبلغ نسبة التوصيل (العامل)
                        $workerAmount = round(($amountToDeduct * $workerPercentage) / 100, 2);
                        
                        // المبلغ الصافي (الباقي)
                        $netAmount = round($amountToDeduct - $companyAmount - $workerAmount, 2);
                        
                        // 3️⃣ إيداع نسبة الشركة في محفظة الأرباح (profits)
                        if ($companyAmount > 0) {
                            $this->walletService->deposit(
                                $companyOwner->id,
                                $companyAmount,
                                'company_profit',
                                $lastParcel->id,
                                \App\Models\Backend\Parcel::class,
                                'Company profit (' . $companyPercentage . '%) from parcel #' . $lastParcel->id,
                                'profits' // ✅ محفظة الأرباح
                            );
                        }
                        
                        // 4️⃣ إيداع نسبة التوصيل في محفظة التكاليف (costs)
                        if ($workerAmount > 0) {
                            $this->walletService->deposit(
                                $companyOwner->id,
                                $workerAmount,
                                'delivery_commission',
                                $lastParcel->id,
                                \App\Models\Backend\Parcel::class,
                                'Delivery commission (' . $workerPercentage . '%) from parcel #' . $lastParcel->id,
                                'costs' // ✅ محفظة التكاليف
                            );
                        }
                        
                        // 5️⃣ إيداع المبلغ الصافي في محفظة التكاليف (costs)
                        if ($netAmount > 0) {
                            $this->walletService->deposit(
                                $companyOwner->id,
                                $netAmount,
                                'parcel_delivery_fee',
                                $lastParcel->id,
                                \App\Models\Backend\Parcel::class,
                                'Net delivery fee from merchant #' . $userID,
                                'costs' // ✅ محفظة التكاليف
                            );
                        }
                        
                        // 6️⃣ حفظ تفاصيل التوزيع في الطلب
                        $lastParcel->update([
                            'company_profit_amount' => $companyAmount,
                            'worker_commission_amount' => $workerAmount,
                            'net_delivery_amount' => $netAmount,
                        ]);
                    }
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
            return $this->responseWithSuccess(
            __('parcel.parcel_logs'), 
            [
                'parcel'       => new ParcelResource($parcel),
            ], 
            200
        );
} catch (\Exception $exception) {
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
                    \Log::error('Parcel Logs Error: ' . $exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine());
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
public function parcelAllStatus1(Request $request)
{
    $status = [];
        $companyType = Auth()->user()->company_type ?? null;
    if ($companyType == \App\Enums\CompanyType::DELIVERY) {
        $status[] = ['id' => ParcelStatus::PENDING, 'status' => __('parcelStatus.' . ParcelStatus::PENDING)];
        $status[] = ['id' => ParcelStatus::DELIVERY_MAN_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_MAN_ASSIGN)];
        $status[] = ['id' => ParcelStatus::DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERED)];
    } 
    else {
        $status[] = ['id' => ParcelStatus::PENDING, 'status' => __('parcelStatus.' . ParcelStatus::PENDING)];
        $status[] = ['id' => ParcelStatus::PICKUP_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::PICKUP_ASSIGN)];
        $status[] = ['id' => ParcelStatus::PICKUP_RE_SCHEDULE, 'status' => __('parcelStatus.' . ParcelStatus::PICKUP_RE_SCHEDULE)];
        $status[] = ['id' => ParcelStatus::RECEIVED_WAREHOUSE, 'status' => __('parcelStatus.' . ParcelStatus::RECEIVED_WAREHOUSE)];
        $status[] = ['id' => ParcelStatus::TRANSFER_TO_HUB, 'status' => __('parcelStatus.' . ParcelStatus::TRANSFER_TO_HUB)];
        $status[] = ['id' => ParcelStatus::DELIVERY_MAN_ASSIGN, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_MAN_ASSIGN)];
        $status[] = ['id' => ParcelStatus::DELIVERY_RE_SCHEDULE, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERY_RE_SCHEDULE)];
        $status[] = ['id' => ParcelStatus::RETURN_TO_COURIER, 'status' => __('parcelStatus.' . ParcelStatus::RETURN_TO_COURIER)];
        $status[] = ['id' => ParcelStatus::PARTIAL_DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::PARTIAL_DELIVERED)];
        $status[] = ['id' => ParcelStatus::DELIVERED, 'status' => __('parcelStatus.' . ParcelStatus::DELIVERED)];
        $status[] = ['id' => ParcelStatus::RETURN_RECEIVED_BY_MERCHANT, 'status' => __('parcelStatus.' . ParcelStatus::RETURN_RECEIVED_BY_MERCHANT)];
    }
    
    return response()->json($status);
}
    //new code

/*private function calculateDeliveryCharge(Request $request): ?array
{
    $companyId = $request->company_id ?? $request->company ?? null;
    if (!$companyId) return null;

    $companyData = \App\Models\User::where('company_id', $companyId)
        ->whereNotNull('company_type')
        ->select('company_type', 'delivery_rate_per_km','rate_per_kg')
        ->first();

    if (!$companyData) return null;

    if (!$request->pickup_long || !$request->pickup_lat || !$request->long || !$request->lat) {
        return null; 
    }

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(60)->withoutVerifying()
            ->withHeaders(['Authorization' => env('ORS_API_KEY'), 'Accept' => 'application/geo+json'])
            ->get('https://api.openrouteservice.org/v2/directions/driving-car', [
                'start' => $request->pickup_long . ',' . $request->pickup_lat,
                'end'   => $request->long . ',' . $request->lat,
            ]);
        
        if (!$response->successful()) return null;
        
        $distanceMeters = $response['features'][0]['properties']['segments'][0]['distance'] ?? 0;
        $distanceKm = $distanceMeters / 1000;

        if ($companyData->company_type == \App\Enums\CompanyType::DELIVERY) {
            $ratePerKm = $companyData->delivery_rate_per_km ?? 1.50;
            $calculatedCharge = $distanceKm * $ratePerKm;
            return [
                'company_type' => $companyData->company_type,
                'distance_km' => round($distanceKm, 2),
                'calculated_delivery_charge' => round($calculatedCharge, 2),
            ];

        } else {
            $weight = $request->weight ?? 0;
            $roundedWeight = ceil($weight); 
            $ratePerKm = $companyData->delivery_rate_per_km ?? 1.50;
            $ratePerKg = $companyData->rate_per_kg ?? 5.00; 
            $calculatedCharge = ($roundedWeight * $ratePerKg) + ($distanceKm * $ratePerKm);

            return [
                'company_type' => $companyData->company_type,
                'weight_kg' => $roundedWeight,
                'distance_km' => round($distanceKm, 2),
                'calculated_delivery_charge' => round($calculatedCharge, 2),
            ];
        }

    } catch (\Exception $e) {
        \Log::error('Failed to calculate delivery charge: ' . $e->getMessage());
        return null;
    }
}*/
private function calculateDeliveryCharge(Request $request): ?array
{
    $companyId = $request->company_id ?? $request->company ?? null;
    if (!$companyId) return null;

    $companyData = \App\Models\User::where('company_id', $companyId)
        ->whereNotNull('company_type')
        ->select(
            'company_type', 
            'delivery_rate_per_km',
            'rate_per_kg',
            'delivery_worker_percentage',
            'company_percentage'
        )
        ->first();

    if (!$companyData) return null;

    if (!$request->pickup_long || !$request->pickup_lat || !$request->long || !$request->lat) {
        return null; 
    }

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(60)->withoutVerifying()
            ->withHeaders(['Authorization' => env('ORS_API_KEY'), 'Accept' => 'application/geo+json'])
            ->get('https://api.openrouteservice.org/v2/directions/driving-car', [
                'start' => $request->pickup_long . ',' . $request->pickup_lat,
                'end'   => $request->long . ',' . $request->lat,
            ]);
        
        if (!$response->successful()) return null;
        
        $distanceMeters = $response['features'][0]['properties']['segments'][0]['distance'] ?? 0;
        $distanceKm = $distanceMeters / 1000;

        if ($companyData->company_type == \App\Enums\CompanyType::DELIVERY) {
            $ratePerKm = $companyData->delivery_rate_per_km ?? 1.50;
            $deliveryCharge = $distanceKm * $ratePerKm;
            
            $result = [
                'company_type' => $companyData->company_type,
                'distance_km' => round($distanceKm, 2),
                'calculated_delivery_charge' => round($deliveryCharge, 2),
            ];

        } else {
            $weight = $request->weight ?? 0;
            $roundedWeight = ceil($weight); 
            $ratePerKm = $companyData->delivery_rate_per_km ?? 1.50;
            $ratePerKg = $companyData->rate_per_kg ?? 5.00; 
            $deliveryCharge = ($roundedWeight * $ratePerKg) + ($distanceKm * $ratePerKm);

            $result = [
                'company_type' => $companyData->company_type,
                'weight_kg' => $roundedWeight,
                'distance_km' => round($distanceKm, 2),
                'calculated_delivery_charge' => round($deliveryCharge, 2),
            ];
        }

        // ========== حساب النسب ==========
        $deliveryCharge = $result['calculated_delivery_charge'];
        
        $companyPercentage = $companyData->company_percentage ?? 0;
        $workerPercentage = $companyData->delivery_worker_percentage ?? 0;
        
        $companyAmount = round(($deliveryCharge * $companyPercentage) / 100, 2);
        $workerAmount = round(($deliveryCharge * $workerPercentage) / 100, 2);
        $netAmount = round($deliveryCharge - $companyAmount - $workerAmount, 2);

        $result['company_percentage'] = $companyPercentage;
        $result['company_amount'] = $companyAmount;
        $result['delivery_worker_percentage'] = $workerPercentage;
        $result['delivery_worker_amount'] = $workerAmount;
        $result['net_delivery_charge'] = $netAmount;

        return $result;

    } catch (\Exception $e) {
        \Log::error('Failed to calculate delivery charge: ' . $e->getMessage());
        return null;
    }
}

// public function verifyWeight(Request $request, $id)
// {
//     $validator = Validator::make($request->all(), [
//         'actual_weight' => 'required|numeric|min:0.1',
//     ]);

//     if ($validator->fails()) {
//         return $this->responseWithError('Validation failed', ['message' => $validator->errors()], 422);
//     }

//     DB::beginTransaction();
//     try {
//         $parcel = $this->repo->get($id);
//         if (!$parcel) {
//             return $this->responseWithError('The parcel could not be found or you do not have access to it.', [], 404);
//         }

//         if ($parcel->status != ParcelStatus::RECEIVED_WAREHOUSE) {
//             return $this->responseWithError('Weight can only be confirmed when the parcel is in the status (received at the warehouse)', [], 422);
//         }

//         $merchantUserId = optional($parcel->merchant)->user_id;
//         if (!$merchantUserId) {
//             return $this->responseWithError('The merchant account associated with this parcel could not be found.', [], 422);
//         }

//         $oldWeight = $parcel->weight;
//         $oldCharge = $parcel->delivery_charge ?? 0;
//         $newWeight = $request->actual_weight;

//         $parcelData = [
//             'company_id' => $parcel->company_id,
//             'weight' => $newWeight,
//             'pickup_lat' => $parcel->pickup_lat,
//             'pickup_long' => $parcel->pickup_long,
//             'lat' => $parcel->customer_lat,
//             'long' => $parcel->customer_long,
//         ];

//         $fakeRequest = new \Illuminate\Http\Request($parcelData);
//         $calculationInfo = $this->calculateDeliveryCharge($fakeRequest);

//         if (!$calculationInfo) {
//             DB::rollBack();
//             return $this->responseWithError('Failed to recalculate shipping costs. Please verify the package details.', [], 500);
//         }

//         $newCharge = $calculationInfo['calculated_delivery_charge'];
//         $difference = $newCharge - $oldCharge;

//         if ($difference > 0) {
//             $this->walletService->deduct(
//                 $merchantUserId,
//                 $difference,
//                 'parcel_weight_difference',
//                 $parcel->id,
//                 \App\Models\Backend\Parcel::class,
//                 "Difference in weight of parcel number#{$parcel->id} (Estimated weight:{$oldWeight}kg, Actual weight:{$newWeight}kg)",
//                 'recharge'
//             );
//         } elseif ($difference < 0) {
//             $this->walletService->credit(
//                 $merchantUserId,
//                 abs($difference),
//                 'parcel_weight_refund',
//                 $parcel->id,
//                 \App\Models\Backend\Parcel::class,
//                 "Recover the weight difference of parcel number#{$parcel->id} (Estimated weight:: {$oldWeight}kg, Actual weight:{$newWeight}kg)"
//             );
//         }

//          $parcel->update([
//             'weight' => $newWeight,
//             'delivery_charge' => $newCharge,
//             'calculate_delivery_charge' => $newCharge,
//         ]);

//         DB::commit();

//         return $this->responseWithSuccess('Weight confirmed and shipping cost adjusted', [
//             'old_weight' => $oldWeight,
//             'new_weight' => $newWeight,
//             'old_charge' => $oldCharge,
//             'new_charge' => $newCharge,
//             'difference_charged' => $difference,
//             'calculation_details' => $calculationInfo,
//             'adjusted_wallet' => 'merchant_wallet'
//         ], 200);

//     } catch (\Exception $e) {
//         DB::rollBack();

//         if (str_contains($e->getMessage(), 'insufficient') || str_contains($e->getMessage(), 'account')) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Insufficient balance',
//             ], 402);
//         }

//         return $this->responseWithError($e->getMessage() ?: 'Error during weight confirmation', [], 500);
//     }
// }
public function verifyWeight(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'actual_weight' => 'required|numeric|min:0.1',
    ]);

    if ($validator->fails()) {
        return $this->responseWithError('Validation failed', ['message' => $validator->errors()], 422);
    }

    DB::beginTransaction();
    try {
        $parcel = $this->repo->get($id);
        if (!$parcel) {
            return $this->responseWithError('The parcel could not be found or you do not have access to it.', [], 404);
        }

        if ($parcel->status != ParcelStatus::RECEIVED_WAREHOUSE) {
            return $this->responseWithError('Weight can only be confirmed when the parcel is in the status (received at the warehouse)', [], 422);
        }

        $merchantUserId = optional($parcel->merchant)->user_id;
        if (!$merchantUserId) {
            return $this->responseWithError('The merchant account associated with this parcel could not be found.', [], 422);
        }

        $oldWeight = $parcel->weight;
        $oldCharge = $parcel->delivery_charge ?? 0;
        $newWeight = $request->actual_weight;

        $parcelData = [
            'company_id' => $parcel->company_id,
            'weight' => $newWeight,
            'pickup_lat' => $parcel->pickup_lat,
            'pickup_long' => $parcel->pickup_long,
            'lat' => $parcel->customer_lat,
            'long' => $parcel->customer_long,
        ];

        $fakeRequest = new \Illuminate\Http\Request($parcelData);
        $calculationInfo = $this->calculateDeliveryCharge($fakeRequest);

        if (!$calculationInfo) {
            DB::rollBack();
            return $this->responseWithError('Failed to recalculate shipping costs. Please verify the package details.', [], 500);
        }

        $newCharge = $calculationInfo['calculated_delivery_charge'];
        $difference = $newCharge - $oldCharge;

        // ========== التحقق من رصيد التاجر إذا كان الفرق موجب ==========
        if ($difference > 0) {
            $merchantWallet = \App\Models\MyWallet::where('user_id', $merchantUserId)
                ->where('type', 'recharge')
                ->where('currency', 'USD')
                ->first();
            
            if (!$merchantWallet || $merchantWallet->balance < $difference) {
                DB::rollBack();
                $currentBalance = $merchantWallet ? $merchantWallet->balance : 0;
                
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance to cover the weight difference. Required: ' . number_format($difference, 2) . ', Available: ' . number_format($currentBalance, 2),
                    'required_amount' => $difference,
                    'available_balance' => $currentBalance,
                ], 402);
            }
        }

        // ========== جلب صاحب الشركة ==========
        $companyOwner = \App\Models\User::where('company_id', $parcel->company_id)
            ->where('company_owner', 1)
            ->first();

        if ($difference > 0) {
            // ✅ خصم الفرق من التاجر
            $this->walletService->deduct(
                $merchantUserId,
                $difference,
                'parcel_weight_difference',
                $parcel->id,
                \App\Models\Backend\Parcel::class,
                "Difference in weight of parcel #{$parcel->id} (Estimated weight: {$oldWeight}kg, Actual weight: {$newWeight}kg)",
                'recharge'
            );

            // ========== توزيع الفرق على محافظ الشركة ==========
            if ($companyOwner) {
                $companyPercentage = $companyOwner->company_percentage ?? 0;
                $workerPercentage = $companyOwner->delivery_worker_percentage ?? 0;
                
                // حساب النسب من الفرق
                $companyAmount = round(($difference * $companyPercentage) / 100, 2);
                $workerAmount = round(($difference * $workerPercentage) / 100, 2);
                $netAmount = round($difference - $companyAmount - $workerAmount, 2);
                
                // إيداع نسبة الشركة في محفظة الأرباح
                if ($companyAmount > 0) {
                    $this->walletService->deposit(
                        $companyOwner->id,
                        $companyAmount,
                        'company_profit_weight_adjustment',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Company profit (' . $companyPercentage . '%) from weight adjustment of parcel #' . $parcel->id,
                        'profits'
                    );
                }
                
                // إيداع نسبة التوصيل في محفظة التكاليف
                if ($workerAmount > 0) {
                    $this->walletService->deposit(
                        $companyOwner->id,
                        $workerAmount,
                        'delivery_commission_weight_adjustment',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Delivery commission (' . $workerPercentage . '%) from weight adjustment of parcel #' . $parcel->id,
                        'costs'
                    );
                }
                
                // إيداع الصافي في محفظة التكاليف
                if ($netAmount > 0) {
                    $this->walletService->deposit(
                        $companyOwner->id,
                        $netAmount,
                        'parcel_delivery_fee_weight_adjustment',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Net delivery fee from weight adjustment of parcel #' . $parcel->id,
                        'costs'
                    );
                }
                
                // حفظ تفاصيل التوزيع في الطلب
                $parcel->update([
                    'company_profit_amount' => ($parcel->company_profit_amount ?? 0) + $companyAmount,
                    'worker_commission_amount' => ($parcel->worker_commission_amount ?? 0) + $workerAmount,
                    'net_delivery_amount' => ($parcel->net_delivery_amount ?? 0) + $netAmount,
                ]);
            }
            
        } elseif ($difference < 0) {
            // ✅ إعادة الفرق للتاجر (الوزن نقص)
            $this->walletService->credit(
                $merchantUserId,
                abs($difference),
                'parcel_weight_refund',
                $parcel->id,
                \App\Models\Backend\Parcel::class,
                "Refund for weight difference of parcel #{$parcel->id} (Estimated weight: {$oldWeight}kg, Actual weight: {$newWeight}kg)"
            );

            // ========== خصم الفرق من محافظ الشركة (عكس العملية) ==========
            if ($companyOwner) {
                // حساب النسب من الفرق القديم (الذي تم توزيعه سابقاً)
                $oldCompanyPercentage = $companyOwner->company_percentage ?? 0;
                $oldWorkerPercentage = $companyOwner->delivery_worker_percentage ?? 0;
                
                $oldCompanyAmount = round((abs($difference) * $oldCompanyPercentage) / 100, 2);
                $oldWorkerAmount = round((abs($difference) * $oldWorkerPercentage) / 100, 2);
                $oldNetAmount = round(abs($difference) - $oldCompanyAmount - $oldWorkerAmount, 2);
                
                // خصم نسبة الشركة من محفظة الأرباح
                if ($oldCompanyAmount > 0) {
                    $this->walletService->deduct(
                        $companyOwner->id,
                        $oldCompanyAmount,
                        'company_profit_weight_refund',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Company profit refund (' . $oldCompanyPercentage . '%) from weight adjustment of parcel #' . $parcel->id,
                        'profits'
                    );
                }
                
                // خصم نسبة التوصيل من محفظة التكاليف
                if ($oldWorkerAmount > 0) {
                    $this->walletService->deduct(
                        $companyOwner->id,
                        $oldWorkerAmount,
                        'delivery_commission_weight_refund',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Delivery commission refund (' . $oldWorkerPercentage . '%) from weight adjustment of parcel #' . $parcel->id,
                        'costs'
                    );
                }
                
                // خصم الصافي من محفظة التكاليف
                if ($oldNetAmount > 0) {
                    $this->walletService->deduct(
                        $companyOwner->id,
                        $oldNetAmount,
                        'parcel_delivery_fee_weight_refund',
                        $parcel->id,
                        \App\Models\Backend\Parcel::class,
                        'Net delivery fee refund from weight adjustment of parcel #' . $parcel->id,
                        'costs'
                    );
                }
                
                // تحديث تفاصيل التوزيع في الطلب
                $parcel->update([
                    'company_profit_amount' => max(0, ($parcel->company_profit_amount ?? 0) - $oldCompanyAmount),
                    'worker_commission_amount' => max(0, ($parcel->worker_commission_amount ?? 0) - $oldWorkerAmount),
                    'net_delivery_amount' => max(0, ($parcel->net_delivery_amount ?? 0) - $oldNetAmount),
                ]);
            }
        }

        // ========== تحديث بيانات الطرد ==========
        $parcel->update([
            'weight' => $newWeight,
            'delivery_charge' => $newCharge,
            'calculate_delivery_charge' => $newCharge,
        ]);

        DB::commit();

        return $this->responseWithSuccess('Weight confirmed and shipping cost adjusted', [
            'old_weight' => $oldWeight,
            'new_weight' => $newWeight,
            'old_charge' => $oldCharge,
            'new_charge' => $newCharge,
            'difference_charged' => $difference,
            'calculation_details' => $calculationInfo,
            'adjusted_wallet' => 'merchant_wallet'
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        if (str_contains($e->getMessage(), 'insufficient') || str_contains($e->getMessage(), 'account')) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance',
            ], 402);
        }

        return $this->responseWithError($e->getMessage() ?: 'Error during weight confirmation', [], 500);
    }
}
}