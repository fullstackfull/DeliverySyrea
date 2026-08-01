<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Backend\Merchant;
use Illuminate\Support\Facades\Cache;
use App\Repositories\Merchant\SallaMerchantRepository; 
use App\Repositories\Parcel\ParcelInterface as ParcelRepository;

class SallaWebhookController extends Controller
{
    protected $sallaRepo;
    protected $repo; // تعريف المتغير المفقود لضمان التوافق مع PHP 8.3/8.4


    public function __construct(SallaMerchantRepository $sallaRepo, ParcelRepository $repo)
    {
        $this->sallaRepo = $sallaRepo;
        $this->repo = $repo;
    }













public function handleCallbacktest(Request $request)
{
    $merchantId = $request->input('merchant');
    $merchant = null;
    $user = null;

    if ($merchantId) {
        $merchant = \App\Models\Backend\Merchant::where('salla_store_id', $merchantId)->first();
        $user = $merchant ? $merchant->user : null;
    }

    // كاش الـ Debug
    Cache::put('salla_webhook_debug', [
        'timestamp'               => now()->toDateTimeString(),
        'x_salla_signature_exists'=> $request->hasHeader('X-Salla-Signature'),
        'x_salla_signature_value' => $request->header('X-Salla-Signature'),
        'all_headers'             => $request->headers->all(),
        'all_input'               => $request->all(),
        'merchant_id'             => $merchantId,
        'merchant_found'          => $merchant ? true : false,
        'user_found'              => $user ? true : false,
    ], now()->addHours(2));

    if (!$merchantId) {
        return response()->json(['message' => 'Ignored: No merchant ID'], 200);
    }

    if (!$merchant || !$user) {
        return response()->json(['message' => 'Ignored: Merchant or associated user not registered'], 200);
    }

    $orderData = $request->input('data.order');
    if (!$orderData) {
        return response()->json(['message' => 'Ignored: No order data found in payload'], 200);
    }

    $shipping = $orderData['shipping'] ?? [];
    $receiver = $shipping['receiver'] ?? [];
    $address  = $shipping['address'] ?? [];
    $pickup   = $shipping['pickup_address'] ?? [];

    $weight = 0.5; 
    if (isset($orderData['shipments'][0]['total_weight']['value'])) {
        $weight = (float) $orderData['shipments'][0]['total_weight']['value'];
    }

    // حساب التكلفة والخصومات الثابتة
    $calculationInfo = $this->calculateDeliveryCharge($request);
    $amountToDeduct = $calculationInfo['calculated_delivery_charge'] ?? 5.00; // 5 كحد أدنى للتيست

    // 🌟 حل المشكلة: بناء وتجهيز كائن الـ chargeDetails ليقرأه الريبو بنجاح
    $chargeDetailsMock = [
        'vatTex'                     => 0,
        'VatAmount'                  => 0,
        'deliveryChargeAmount'       => $amountToDeduct,
        'codChargeAmount'            => 0,
        'totalDeliveryChargeAmount'  => $amountToDeduct,
        'currentPayable'             => $orderData['amounts']['total']['amount'] ?? 0,
        'packagingAmount'            => 0,
        'liquidFragileAmount'        => 0
    ];

    // دمج البيانات بالصيغة المتوافقة 100% مع الـ Repository
    $request->merge([
        'chargeDetails'          => json_encode($chargeDetailsMock), // لتخطي جدار الـ json_decode
        'company_id'             => $user->company_id ?? 1,
        'merchant_id'            => $merchant->id,
        'delivery_type_id'       => 1, 
        'category_id'            => 1, // حقل مطلوب بالريبو
        'shop_id'                => \App\Models\MerchantShops::where('merchant_id', $merchant->id)->first()->id ?? null,
        
        // بيانات المستلم
        'customer_name'          => $receiver['name'] ?? 'Salla Customer',
        'customer_phone'         => $receiver['phone'] ?? ($orderData['customer']['mobile'] ?? ''),
        'customer_address'       => $address['shipping_address'] ?? 'Damascus',
        'lat'                    => $address['geo_coordinates']['lat'] ?? 33.5138,
        'long'                   => $address['geo_coordinates']['lng'] ?? 36.2765,
        
        // بيانات النقل
        'pickup_phone'           => $shipping['shipper']['phone'] ?? $user->phone ?? '00000',
        'pickup_address'         => $pickup['shipping_address'] ?? 'Main Branch',
        'pickup_lat'             => $pickup['geo_coordinates']['lat'] ?? 33.5138,
        'pickup_long'            => $pickup['geo_coordinates']['lng'] ?? 36.2765,
        
        'invoice_no'             => $orderData['reference_id'] ?? null,
        'cash_collection'        => $orderData['amounts']['total']['amount'] ?? 0,
        'selling_price'          => $orderData['amounts']['sub_total']['amount'] ?? 0,
        'weight'                 => $weight,
        'note'                   => $orderData['note'] ?? 'Salla Order Webhook',
    ]);

    // 🌟 لتخطي مشكلة الخصم الثنائي والتأكد من توفر المحفظة قبل فتح الـ Transaction
    $merchantWallet = \App\Models\MyWallet::where('user_id', $user->id)
        ->where('type', 'recharge')
        ->first();
    
    // إذا كان الميرشنت مفعل ميزة استخدام المحفظة بنظامه نقارن رصيده
    if ($merchant->wallet_use_activation == \App\Enums\Status::ACTIVE) {
        if (!$merchantWallet || $merchantWallet->balance < $amountToDeduct) {
            return response()->json(['message' => 'Insufficient wallet balance'], 402);
        }
    }

    // 🌟 لتفادي خطأ Auth::user() داخل الريبو نقوم بتسجيل دخول المستخدم مؤقتاً أثناء معالجة الـ Request
    if (implode('.', array_slice(explode('.', app()->version()), 0, 2)) >= '11.0') {
        // لارافيل 11 فما فوق
        \Illuminate\Support\Facades\Context::add('user', $user);
    } else {
        // لارافيل 10 فما دون
        \Illuminate\Support\Facades\Auth::login($user);
    }

    \DB::beginTransaction();

    try {
        // استدعاء دالة الـ store بالـ sallaRepo (أو الـ repo الممرر بالـ Constructor)
        $isStored = $this->sallaRepo->store($request, $merchant->id);

        if ($isStored) {
            $lastParcel = \App\Models\Backend\Parcel::where('merchant_id', $merchant->id)
                ->latest()
                ->first();
            
            if ($lastParcel) {
                // تحديث السعر الفعلي المحسوب وتحديث الحالة إلى مستودع
                $lastParcel->update([
                    'calculate_delivery_charge' => $amountToDeduct
                ]);
                
                $this->sallaRepo->statusUpdate($lastParcel->id, \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE);
                
                // حساب وتوزيع الأرباح على الأدمن والمندوب والشركة
                $companyOwner = \App\Models\User::where('company_id', $lastParcel->company_id)
                    ->where('company_owner', 1)
                    ->first();
                
                if ($companyOwner) {
                    $companyPercentage = $companyOwner->company_percentage ?? 0;
                    $workerPercentage  = $companyOwner->delivery_worker_percentage ?? 0;
                    
                    $companyAmount = round(($amountToDeduct * $companyPercentage) / 100, 2);
                    $workerAmount  = round(($amountToDeduct * $workerPercentage) / 100, 2);
                    $netAmount     = round($amountToDeduct - $companyAmount - $workerAmount, 2);
                    
                    if (isset($this->walletService)) {
                        if ($companyAmount > 0) {
                            $this->walletService->deposit($companyOwner->id, $companyAmount, 'company_profit', $lastParcel->id, \App\Models\Backend\Parcel::class, 'Company profit #' . $lastParcel->id, 'profits');
                        }
                        if ($workerAmount > 0) {
                            $this->walletService->deposit($companyOwner->id, $workerAmount, 'delivery_commission', $lastParcel->id, \App\Models\Backend\Parcel::class, 'Worker commission #' . $lastParcel->id, 'costs');
                        }
                        if ($netAmount > 0) {
                            $this->walletService->deposit($companyOwner->id, $netAmount, 'parcel_delivery_fee', $lastParcel->id, \App\Models\Backend\Parcel::class, 'Net fee #' . $lastParcel->id, 'costs');
                        }
                    }

                    $lastParcel->update([
                        'company_profit_amount'   => $companyAmount,
                        'worker_commission_amount'=> $workerAmount,
                        'net_delivery_amount'     => $netAmount,
                    ]);
                }
            }
            
            \DB::commit();
            return response()->json(['message' => 'Processed and Parcel Created successfully'], 200);
            
        } else {
            \DB::rollBack();
            return response()->json(['message' => 'Failed to store parcel via repo logic'], 500);
        }
    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Salla Webhook Error: ' . $e->getMessage());
        return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
    }
}
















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

    // ✨ مسار المنصات الخارجية (مثل سلة) بسعر ثابت ودون الحاجة للإحداثيات
    if ($request->has('custom_delivery_charge')) {
        $deliveryCharge = $request->input('custom_delivery_charge');

        $result = [
            'company_type' => $companyData->company_type,
            'calculated_delivery_charge' => round($deliveryCharge, 2),
            'is_external_platform' => true,
        ];
    } else {
        // المسار الطبيعي للتطبيق والموقع المبني على الكيلومترات الإحداثية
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
        } catch (\Exception $e) {
            \Log::error('Failed to calculate delivery charge: ' . $e->getMessage());
            return null;
        }
    }

    // ========== حساب النسب المشتركة وتجهيز المصفوفة العائدة ==========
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
}
public function handleCallbacktest7657657657(Request $request)
{
    $merchantId = $request->input('merchant');
    $merchant = null;
    $user = null;

    if ($merchantId) {
        $merchant = Merchant::where('salla_store_id', $merchantId)->first();
        $user = $merchant ? $merchant->user : null;
    }

    // 🌟 تحديث كاش الـ Debug ليلتقط تفاصيل التوقيع والهيدرز بوضوح
    Cache::put('salla_webhook_debug', [
        'timestamp'       => now()->toDateTimeString(),
        'x_salla_signature_exists' => $request->hasHeader('X-Salla-Signature'),
        'x_salla_signature_value'  => $request->header('X-Salla-Signature'), // هذا هو التوقيع المطلوب
        'all_headers'     => $request->headers->all(), // لرؤية كل الهيدرز القادمة
        'all_input'       => $request->all(),
        'merchant_id'     => $merchantId,
        'merchant_found'  => $merchant ? true : false,
        'user_found'      => $user ? true : false,
    ], now()->addHours(2));

    if (!$merchantId) {
        return response()->json(['message' => 'Ignored: No merchant ID'], 200);
    }

    if (!$merchant) {
        return response()->json(['message' => 'Ignored: Merchant not registered'], 200);
    }

    return response()->json(['message' => 'Processed successfully'], 200);
}

// 🌟 الدالة الثانية - لعرض آخر بيانات محفوظة بالكاش
public function showWebhookDebug()
{
    $data = Cache::get('salla_webhook_debug');

    if (!$data) {
        return response()->json(['message' => 'لا يوجد أي طلب محفوظ بعد']);
    }

    return response()->json($data, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
public function clearWebhookDebug()
{
    // 🌟 حذف المفتاح الخاص بسلة من الكاش
    Cache::forget('salla_webhook_debug');

    return response()->json([
        'success' => true,
        'message' => 'تم تفريغ كاش الـ Webhook الخاص بسلة بنجاح، يمكنك الاختبار الآن!'
    ], 200, [], JSON_UNESCAPED_UNICODE);
}







    /**
     * استقبال الويب هوك الرئيسي
     */
    public function handle(Request $request)
    {
        // 1. التحقق من التوقيع الرقمي (أزل التعليق عندما تريد تفعيله في الإنتاج)
        /*
        $signature = $request->header('X-Salla-Signature');
        $secret = config('services.salla.webhook_secret');
        if (hash_hmac('sha256', $request->getContent(), $secret) !== $signature) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        */
die("أنا هون وعم أشتغل غصبن عن الكل");
        $payload = $request->all();
        $event = $payload['event'] ?? '';

        // تسجيل إجباري في اللوغ وفي كاش السيرفر للتأكد من وصول الطلب
        Log::info("Salla Webhook Received Event: " . $event);
        error_log("Salla Webhook Hit! Event: " . $event);

        switch ($event) {
            case 'order.created':
                $this->createParcelFromSalla($payload['data'] ?? [], $payload['merchant'] ?? null);
                break;

            case 'order.shipment.cancelled':
                $this->cancelShipmentFromSalla($payload['data'] ?? [], $payload['merchant'] ?? null);
                break;

            case 'order.status.updated':
                $this->updateOrderStatusFromSalla($payload['data'] ?? [], $payload['merchant'] ?? null);
                break;

            default:
                Log::warning("Unhandled Salla event: " . $event);
                break;
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * حدث إنشاء طلب جديد وتحويله لشحنة
     */
    protected function createParcelFromSalla($orderData, $sallaStoreId)
    {
        Log::info("Processing order.created for Salla Store ID: " . $sallaStoreId);

        $merchant = Merchant::where('salla_store_id', $sallaStoreId)->first();
        if (!$merchant) {
            Log::error("Merchant not found for Salla Store ID: " . $sallaStoreId);
            return;
        }

        $shipping = $orderData['shipping'] ?? [];
        $address = $shipping['address'] ?? [];
        $customer = $orderData['customer'] ?? [];

        // الحسبة المالية المتوقعة في السيرفر
        $chargeDetails = (object)[
            'vatTex'                     => 0,
            'VatAmount'                  => 0,
            'deliveryChargeAmount'       => $shipping['price']['amount'] ?? 0,
            'codChargeAmount'            => 0,
            'totalDeliveryChargeAmount'  => $shipping['price']['amount'] ?? 0,
            'currentPayable'             => $orderData['amounts']['total']['amount'] ?? 0,
            'packagingAmount'            => 0
        ];

        // الحل الجذري: دمج البيانات مباشرة في الـ request العالمي الحالي 
        // لكي يراها الـ Repository والـ Validation والمسافات بوضوح تّام
        request()->merge([
            'merchant_id'      => $merchant->id,
            'shop_id'          => $merchant->default_shop_id, 
            'category_id'      => 1, 
            'invoice_no'       => $orderData['reference_id'] ?? 'Salla-' . $orderData['id'],
            'cash_collection'  => $orderData['amounts']['total']['amount'] ?? 0,
            'selling_price'    => $orderData['amounts']['total']['amount'] ?? 0,
            
            // بيانات المستلم
            'customer_name'    => ($customer['first_name'] ?? 'Guest') . ' ' . ($customer['last_name'] ?? ''),
            'customer_phone'   => $customer['mobile'] ?? '',
            'customer_address' => $address['shipping_address'] ?? $address['street'] ?? 'N/A',
            'lat'              => $address['geo_coordinates']['lat'] ?? $address['lat'] ?? 0,
            'long'             => $address['geo_coordinates']['lng'] ?? $address['lng'] ?? 0,
            
            // بيانات الشحنة والأمان
            'weight'           => $orderData['total_weight'] ?? 1,
            'delivery_type_id' => 1, 
            'priority_id'      => 1, 
            'chargeDetails'    => json_encode($chargeDetails),
            'note'             => $orderData['notes'] ?? '',
            'pickup_phone'     => $merchant->user->phone ?? '0000000000',
            'pickup_address'   => $merchant->user->address ?? 'N/A'
        ]);

        try {
            // استدعاء الريبو بالطلب المدمج ليقوم بحساب المسافات والخصم والإنشاء
            $this->repo->store(request());
            Log::info("Parcel created successfully for Salla Order: " . ($orderData['id'] ?? ''));
        } catch (\Exception $e) {
            Log::error("Failed to create parcel for Salla order: " . ($orderData['id'] ?? '') . " | Error: " . $e->getMessage() . " | Line: " . $e->getLine());
        }
    }

    protected function cancelShipmentFromSalla($data, $merchantId)
    {
        $shippingNumber = $data['shipping_number'] ?? null; 
        $referenceId = $data['reference_id'] ?? null;
        Log::info("Processing shipment cancellation from Salla. Shipping No: {$shippingNumber} | Order Ref: {$referenceId}");
    }

    protected function updateOrderStatusFromSalla($data, $merchantId)
    {
        $order = $data['order'] ?? [];
        $referenceId = $order['reference_id'] ?? null;
        $statusSlug = $order['status']['slug'] ?? ''; 
        $statusName = $order['status']['name'] ?? ''; 
        Log::info("Processing status update from Salla. Order Ref: {$referenceId} | Status: {$statusName} ({$statusSlug})");
    }

    // =========================================================================
    // دالات الـ OAuth والربط (تم تنظيفها وحفظها بدون كود مكرر)
    // =========================================================================

    public function handleCallback(Request $request)
    {
        $code = $request->query('code');
        $response = Http::asForm()->post('https://accounts.salla.sa/oauth2/token', [
            'client_id'     => env('SALLA_CLIENT_ID'),
            'client_secret' => env('SALLA_CLIENT_SECRET'),
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => env('SALLA_REDIRECT_URI'),
        ]);

        if ($response->failed()) {
            return "فشل في عملية الربط: " . $response->body();
        }

        $tokenData = $response->json();
        $merchantInfo = Http::withToken($tokenData['access_token'])
            ->get('https://api.salla.dev/admin/v2/store/info')
            ->json()['data'];

        $merchant = $this->sallaRepo->storeFromSalla($merchantInfo, $tokenData);

        if (!$merchant) {
            Log::error('Salla Callback Error: Repository returned null.');
            return "حدث خطأ أثناء حفظ بيانات المتجر.";
        }

        $user = $merchant->user; 
        $loginToken = \Illuminate\Support\Str::random(64);
        $user->update([
            'temporary_login_token' => $loginToken,
            'token_expires_at'      => now()->addMinutes(2),
        ]);

        $subdomain = $user->tenantDetails->domains[0]->domain;
        $targetUrl = scheme_name($subdomain) . "/salla/secure-login";
        $secureHash = md5($user->id . env('APP_KEY') . date('YmdHi'));

        return "
            <form id='sallaLoginForm' action='{$targetUrl}' method='POST'>
                <input type='hidden' name='user_id' value='{$user->id}'>
                <input type='hidden' name='secure_hash' value='{$secureHash}'>
            </form>
            <script>document.getElementById('sallaLoginForm').submit();</script>
        ";
    }

    public function handleIframeAuth(Request $request)
    {
        $token = $request->query('token');
        try {
            $parts = explode('.', $token);
            $payloadRaw = $parts[2];
            $decodedText = base64_decode(str_pad(strtr($payloadRaw, '-_', '+/'), strlen($payloadRaw) % 4, '=', STR_PAD_RIGHT));
            $jsonOnly = substr($decodedText, strpos($decodedText, '{'), strrpos($decodedText, '}') - strpos($decodedText, '{') + 1);
            $data = json_decode($jsonOnly, true);
            $merchantId = $data['data']['merchant_id'] ?? null;

            $merchant = Merchant::where('salla_store_id', $merchantId)->first();
            if (!$merchant) return "خطأ: المتجر غير مسجل.";

            $user = \App\Models\User::find($merchant->user_id);
            if (!$user) return "خطأ: لا يوجد مستخدم مرتبط.";

            $loginToken = \Illuminate\Support\Str::random(64);
            $user->update([
                'temporary_login_token' => $loginToken,
                'token_expires_at'      => now()->addMinutes(2),
            ]);

            $subdomain = $user->tenantDetails->domains[0]->domain ?? null;
            $targetUrl = ($request->secure() ? 'https://' : 'http://') . $subdomain . "/salla/secure-login";
            $secureHash = md5($user->id . $loginToken . env('APP_KEY') . date('YmdHi'));

            return "
                <form id='sallaLoginForm' action='{$targetUrl}' method='POST'>
                    <input type='hidden' name='user_id' value='{$user->id}'>
                    <input type='hidden' name='login_token' value='{$loginToken}'>
                    <input type='hidden' name='secure_hash' value='{$secureHash}'>
                </form>
                <script>document.getElementById('sallaLoginForm').submit();</script>
            ";
        } catch (\Exception $e) {
            return "خطأ: " . $e->getMessage();
        }
    }
}