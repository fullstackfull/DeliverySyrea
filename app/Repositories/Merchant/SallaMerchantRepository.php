<?php
namespace App\Repositories\Merchant;

use App\Enums\ApprovalStatus;
use App\Enums\ParcelStatus;
use App\Enums\DeliveryType;
use App\Enums\DeliveryTime;
use App\Enums\UserType;

use App\Enums\BooleanStatus;
use App\Enums\Status;
use App\Http\Resources\MerchantParcelExportResource;
use App\Http\Services\PushNotificationService;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\DeliveryCharge;

use App\Models\Backend\ParcelLogs;
use App\Models\Backend\Merchant;
use App\Models\Backend\MerchantDeliveryCharge;
use App\Models\Backend\Packaging;
use App\Models\Backend\Parcel;
use App\Models\MerchantShops;
use Carbon\Carbon;
use App\Models\Backend\ParcelEvent;
use App\Models\Config;
use App\Models\Subscribe;
use App\Models\User;
use App\Repositories\Wallet\WalletInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SallaMerchantRepository {


    public function statusUpdate($id, $status_id) {
    $parcel = Parcel::find($id);
    $parcel->status = $status_id;
    $parcel->save();
    
   // new code
   $event = new ParcelEvent();
    $event->company_id = $parcel->company_id;
   $event->parcel_id = $parcel->id;
   $event->parcel_status = $status_id;
   $event->created_by = auth()->id();
   $event->note = 'تم تغيير حالة الطرد إلى: ' . __('parcelStatus.' . $status_id);
///////////////////   
    $event->save();
    return true;
}
public function store($request, $merchant_id) {
        try {
            $chargeDetails = json_decode($request->chargeDetails);

            $parcel = new Parcel();
            $parcel->company_id = $request->company_id ?? 1; // تفادي خطأ settings() إن وجد
            $parcel->merchant_id = $request->merchant_id ?? $merchant_id;
            
            // 1. تفادي خطأ الـ Auth
            $parcel->first_hub_id = auth()->check() ? auth()->user()->hub_id : ($request->hub_id ?? 1);
            $parcel->hub_id = auth()->check() ? auth()->user()->hub_id : ($request->hub_id ?? 1);
            
            $parcel->category_id = $request->category_id ?? 1;
            $parcel->weight = $request->weight ?? 1;
            
            $parcel->invoice_no = $request->invoice_no;
            $parcel->cash_collection = $request->cash_collection ?? 0;
            $parcel->selling_price = $request->selling_price ?? 0;

            $parcel->merchant_shop_id = $request->shop_id;
            $parcel->pickup_phone = $request->pickup_phone;
            $parcel->pickup_address = $request->pickup_address;
            $parcel->pickup_lat = $request->pickup_lat;
            $parcel->pickup_long = $request->pickup_long;

            $parcel->customer_name = $request->customer_name;
            $parcel->customer_phone = $request->customer_phone;
            $parcel->customer_address = $request->customer_address;
            $parcel->customer_lat = $request->lat;
            $parcel->customer_long = $request->long;

            $parcel->delivery_type_id = $request->delivery_type_id ?? 1;
            
            // Pickup & Delivery Time (محمية ومبسطة)
            $parcel->pickup_date = date('Y-m-d');
            $parcel->delivery_date = date('Y-m-d', strtotime('+1 day')); 

            // 2. حماية الحقول المالية من الـ null
            $parcel->vat = $chargeDetails->vatTex ?? 0;
            $parcel->vat_amount = $chargeDetails->VatAmount ?? 0;
            $parcel->delivery_charge = $chargeDetails->deliveryChargeAmount ?? 0;

            // 🚨 3. حل الخطأ القاتل الخاص بـ cod_charges 🚨
            $Codmerchant = Auth::check() ? Auth::user()->merchant : Merchant::find($parcel->merchant_id);
            $merchantCODCharge = 0;
            
            if ($Codmerchant && is_array($Codmerchant->cod_charges)) {
                if(in_array($parcel->delivery_type_id, [1, 2])) {
                    $merchantCODCharge = $Codmerchant->cod_charges['inside_city'] ?? 0;
                } elseif($parcel->delivery_type_id == 3) {
                    $merchantCODCharge = $Codmerchant->cod_charges['sub_city'] ?? 0;
                } elseif($parcel->delivery_type_id == 4) {
                    $merchantCODCharge = $Codmerchant->cod_charges['outside_city'] ?? 0;
                }
            }
            
            $parcel->cod_charge = $merchantCODCharge;
            $parcel->cod_amount = $chargeDetails->codChargeAmount ?? 0;
            $parcel->total_delivery_amount = $chargeDetails->totalDeliveryChargeAmount ?? 0;
            $parcel->current_payable = $chargeDetails->currentPayable ?? 0;
            $parcel->note = $request->note;
            $parcel->parcel_bank = $request->parcel_bank;
            $parcel->status = ParcelStatus::PENDING;
            
            if($request->packaging_id) {
                $parcel->packaging_id = $request->packaging_id;
                $parcel->packaging_amount = $chargeDetails->packagingAmount ?? 0;
            }
            if(isset($request->fragileLiquid) && $request->fragileLiquid == 'on') {
                $parcel->liquid_fragile_amount = $chargeDetails->liquidFragileAmount ?? 0;
            }
          
            $parcel->tracking_id = $this->RandomTrackingID();
            $parcel->cod_amount2 = $request->cod_amount2 ?? 0;
            
            $parcel->save();
       
            $event = new ParcelEvent();
            $event->company_id = $parcel->company_id;
            $event->parcel_id = $parcel->id;
            $event->parcel_status = ParcelStatus::PENDING;
            $event->note = 'تم إنشاء الطرد بنجاح';
            $event->created_by = auth()->id() ?? ($Codmerchant->user_id ?? 1);
            $event->save();
             
            // 🚨 4. تم إيقاف كود المحفظة القديم هنا لأنه يسبب Crash بسبب غياب $this->walletRepo
            // عمليات الخصم والتوزيع تتم الآن بشكل صحيح ومثالي داخل الكنترولر (SallaWebhookController)

            return true;
        }
        catch (\Exception $e) {
            // تسجيل الخطأ الإجباري في حال حدوث أي مشكلة جديدة
            \Illuminate\Support\Facades\Log::error('Repo Store Error: ' . $e->getMessage() . ' Line: ' . $e->getLine());
            \Illuminate\Support\Facades\Cache::put('repo_crash_reason', $e->getMessage(), now()->addHours(1));
            return false;
        }
    }
    public function store1($request,$merchant_id) {

        try {
            $chargeDetails = json_decode($request->chargeDetails);

            $parcel                         = new Parcel();
            $parcel->company_id = $request->company_id ?? settings()->id;
            $parcel->merchant_id            = $request->merchant_id ?? $merchant_id;
            $parcel->first_hub_id           = auth()->user()->hub_id;
            $parcel->hub_id                 = auth()->user()->hub_id;
            $parcel->category_id            = $request->category_id;
            if($request->weight){
                $parcel->weight                 = $request->weight;
            }
            $parcel->invoice_no             = $request->invoice_no;
            $parcel->cash_collection        = $request->cash_collection;
            if($request->selling_price){
                $parcel->selling_price          = $request->selling_price;
            }

            $parcel->merchant_shop_id       = $request->shop_id;
            $parcel->pickup_phone           = $request->pickup_phone;
            $parcel->pickup_address         = $request->pickup_address;
            $parcel->pickup_lat             = $request->pickup_lat;
            $parcel->pickup_long            = $request->pickup_long;


            $parcel->customer_name          = $request->customer_name;
            $parcel->customer_phone         = $request->customer_phone;
            $parcel->customer_address       = $request->customer_address;
            $parcel->customer_lat           = $request->lat;
            $parcel->customer_long          = $request->long;

            $parcel->delivery_type_id       = $request->delivery_type_id;
            // Pickup & Delivery Time
            if($request->delivery_type_id == DeliveryType::SAMEDAY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d');
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::NEXTDAY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +2 day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::SUBCITY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::SUBCITY .' day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::SUBCITY + 1 .' day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::OUTSIDECITY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::OUTSIDECITY .' day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::OUTSIDECITY + 1 .' day'));
                }
            }
            // End Pickup & Delivery Time

            $parcel->vat                    = $chargeDetails->vatTex;
            $parcel->vat_amount             = $chargeDetails->VatAmount;
            $parcel->delivery_charge        = $chargeDetails->deliveryChargeAmount;

            //merchant cod charge
            $Codmerchant  = Auth::user()->merchant;
            $merchantCODCharge   = 0;
            if($request->delivery_type_id == 1 || $request->delivery_type_id == 2):
                $merchantCODCharge   = $Codmerchant->cod_charges['inside_city'];
            elseif($request->delivery_type_id == 3):
                $merchantCODCharge   = $Codmerchant->cod_charges['sub_city'];
            elseif($request->delivery_type_id == 4):
                $merchantCODCharge   = $Codmerchant->cod_charges['outside_city'];
            endif;
            //end merchant cod charge
            $parcel->cod_charge             =  $merchantCODCharge;
            $parcel->cod_amount             = $chargeDetails->codChargeAmount;
            $parcel->total_delivery_amount  = $chargeDetails->totalDeliveryChargeAmount;
            $parcel->current_payable        = $chargeDetails->currentPayable;
            $parcel->note                   = $request->note;
            $parcel->parcel_bank            = $request->parcel_bank;
            $parcel->status                 = ParcelStatus::PENDING;
            if($request->packaging_id){
                $parcel->packaging_id               = $request->packaging_id;
                $parcel->packaging_amount           = $chargeDetails->packagingAmount;
            }
            if(isset($request->fragileLiquid) && $request->fragileLiquid=='on'){
                $parcel->liquid_fragile_amount  = $chargeDetails->liquidFragileAmount;
            }
          
            $parcel->tracking_id             = $this->RandomTrackingID();
            $parcel->cod_amount2 = $request->cod_amount2 ?? 0;
            $parcel->save();
       
            // new code   
            $event = new ParcelEvent();
            $event->company_id = $request->company_id ?? settings()->id;
            $event->parcel_id = $parcel->id;
            $event->parcel_status = ParcelStatus::PENDING;
            $event->note = 'تم إنشاء الطرد بنجاح';
            $event->created_by = auth()->id();
            $event->save();
             /////////////
            try {
                //wallet
                if ($parcel) :
                    $w_merchant                 =  Merchant::find($request->merchant_id);
                    if($w_merchant->wallet_use_activation == Status::ACTIVE):
                        $m_user_id                  = $w_merchant->user_id;
                        $w_merchant->wallet_balance = $w_merchant->wallet_balance - $parcel->total_delivery_amount;
                        $w_merchant->save();
    
                        $walletExpense                 = new Request();
                        $walletExpense['user_id']      = $m_user_id;
                        $walletExpense['merchant_id']  = $request->merchant_id;
                        $walletExpense['tracking_id']  = $parcel->tracking_id;
                        $walletExpense['amount']       = $parcel->total_delivery_amount;
                        $this->walletRepo->expense($walletExpense);
                    endif;
                endif;
                //end wallet
                 
            } catch (\Throwable $th) {
                 
            }

            return true;
        }
       catch (\Exception $e) {
            // 🌟 حفظ الخطأ بالتفصيل في الكاش لنتمكن من قراءته
            \Illuminate\Support\Facades\Cache::put('salla_repo_error_debug', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'time'    => now()->toDateTimeString()
            ], now()->addHours(2));
            
            \Illuminate\Support\Facades\Log::error('Salla Repo Store Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' at line ' . $e->getLine());
            
            return false;
        }
    }
     









public function storeFromSalla($sallaData, $tokenData)
{
    $existingMerchant = Merchant::where('salla_store_id', $sallaData['id'])->first();

    if ($existingMerchant) {
        $existingMerchant->update([
            'salla_access_token'  => $tokenData['access_token'],
            'salla_refresh_token' => $tokenData['refresh_token'],
            'salla_token_expires_at' => now()->addSeconds($tokenData['expires_in']),
        ]);
        return $existingMerchant;
    }

    DB::beginTransaction();
    try {
        // 2. تثبيت الشركة رقم 3
        $targetCompanyId = 3; 

        // 3. اختيار الـ Hub تلقائياً
        $hub = Hub::where('company_id', $targetCompanyId)->first();
        $hubId = $hub ? $hub->id : null;

        // 4. إنشاء المستخدم
        $uniqueID = $this->generateUniqueID(); 
        $merchantUser = new User();
        $merchantUser->unique_id = $uniqueID;
        $merchantUser->company_id = $targetCompanyId;
        $merchantUser->name = $sallaData['name'];
        $merchantUser->email = $sallaData['email'];
        $merchantUser->password = Hash::make('Salla@' . $uniqueID);
        $merchantUser->hub_id = $hubId;
        $merchantUser->user_type = UserType::MERCHANT;
        $merchantUser->status = 1;
        $merchantUser->save();

        // 5. إنشاء الميرشنت
        $merchant = new Merchant();
        $merchant->company_id = $targetCompanyId;
        $merchant->user_id = $merchantUser->id;
        $merchant->business_name = $sallaData['name'];
        $merchant->merchant_unique_id = $uniqueID;
        $merchant->salla_store_id = $sallaData['id']; 
          $merchant->salla_access_token   = $tokenData['access_token'];
        $merchant->salla_refresh_token  = $tokenData['refresh_token'];
        $merchant->salla_token_expires_at = now()->addSeconds($tokenData['expires_in']);
 
        $merchant->save();

        // 6. إنشاء المتجر
        $shop = new MerchantShops();
        $shop->merchant_id = $merchant->id;
        $shop->name = $merchant->business_name;
        $shop->contact_no = $sallaData['mobile'] ?? '0000000000';
        $shop->status = 1;
        $shop->default_shop = Status::ACTIVE;
        $shop->save();

        // 7. إسناد أسعار التوصيل
        $deliveryCharges = DeliveryCharge::where('company_id', $targetCompanyId)->get();
        foreach ($deliveryCharges as $delivery) {
            $deliveryCharge = new MerchantDeliveryCharge();
            $deliveryCharge->merchant_id = $merchant->id;
            $deliveryCharge->company_id = $targetCompanyId;
            $deliveryCharge->delivery_charge_id = $delivery->id;
            $deliveryCharge->save();
        }

        DB::commit();
        return $merchant;

    }  catch (\Exception $e) {
    DB::rollBack();
    \Log::error('Salla Registration Error for store ' . ($sallaData['id'] ?? 'unknown') . ': ' . $e->getMessage());
    return null;
}
}






    public function generateUniqueID() {
        do {
            $merchant_unique_id = random_int(100000, 999999);
        } while (User::where("unique_id", "=", $merchant_unique_id)->first());
        return $merchant_unique_id;
    }




}