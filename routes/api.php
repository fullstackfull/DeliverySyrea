<?php

use App\Http\Controllers\Api\V10\AccountTransactionController;
use App\Http\Controllers\Api\V10\AnalyticsController;
use App\Http\Controllers\Api\V10\DashboardController;
use App\Http\Controllers\Api\V10\DeliveryManIncomeExpenseController;
use App\Http\Controllers\Api\V10\DeliveryManParcelController;
use App\Http\Controllers\Api\V10\FraudController;
use App\Http\Controllers\Api\V10\HubController;
use App\Http\Controllers\Api\V10\MyWalletController;
use App\Http\Controllers\Api\V10\NewsOfferController;
use App\Http\Controllers\Api\V10\ParcelController;
use App\Http\Controllers\Api\V10\PaymentAccountController;
use App\Http\Controllers\Api\V10\PaymentRequestController;
use App\Http\Controllers\Api\V10\PushNotificationController;
use App\Http\Controllers\Api\V10\SettingsController;
use App\Http\Controllers\Api\V10\ShopsController;
use App\Http\Controllers\Api\V10\StatementsController;
use App\Http\Controllers\Api\V10\SupportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V10\AuthController;
use App\Http\Controllers\Api\V10\DeliverymanController;
use App\Http\Controllers\Api\V10\GeneralSettingCotroller;
use App\Http\Controllers\Api\V10\InvoiceController;
use App\Http\Controllers\Api\V10\ReportController;
use App\Http\Controllers\DeveloperSeries\company;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\DeveloperSeries\MerchantShopController;
use App\Http\Controllers\DeveloperSeries\HubApiController;
use App\Http\Controllers\DeveloperSeries\MarchantApiController;
use App\Http\Controllers\DeveloperSeries\WalletApiController;
use App\Http\Controllers\DeveloperSeries\ParcelApiController;
use App\Http\Controllers\Backend\ParcelController as ParcelController1;
use App\Http\Controllers\DeveloperSeries\DeliveryManApiController;
use App\Http\Controllers\DeveloperSeries\ApiMyWalletController;
use App\Http\Controllers\SallaWebhookController;

/*DeveloperSeries
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/merchant/verify', [MarchantApiController::class, 'verifySecurityId']);
Route::post('/parcel/create-with-security', [ParcelController::class, 'storeWithSecurityId']);
Route::get('parcel/list-with-security', [ParcelController::class, 'indexWithSecurityId']); // 👈 الدالة الجديدة
Route::get('/parcel/tracking-logs/{track_id}', [ParcelController::class, 'parcelTrackingLogsBySecrit']);
Route::post('/parcel/calculateByCity', [ParcelController::class, 'calculateByCity']);
Route::get('/parcel/governorates', [ParcelController::class, 'getGovernorates']);
Route::post('/parcel/create-with-security', [ParcelController::class, 'storeWithSecurityId']);

Route::get('/clear-everything', function() {
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return "تم تنظيف الكاش بنجاح!";
});

Route::get('/salla/webhook-debug', [SallaWebhookController::class, 'showWebhookDebug']);
Route::get('/clear/webhook-debug', [SallaWebhookController::class, 'clearWebhookDebug']);


Route::get('/salla/callback/test', [SallaWebhookController::class, 'handleCallbacktest']);

Route::post('/salla/callback/test', [SallaWebhookController::class, 'handleCallbacktest'])->middleware('salla.webhook');

Route::post('/salققla/callback/test', [SallaWebhookController::class, 'handleCallbacktest']);

Route::post('/salla/webhook', [SallaWebhookController::class, 'handle']);




Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v10')->group(function() {

    Route::middleware(['CheckApiKey'])->group(function () {

        // all apis goes here
        Route::post('/register',                                        [AuthController::class, 'register']);
        Route::post('/signin',                                          [AuthController::class, 'signin']);
        Route::post('/deliveryman/login',                               [AuthController::class, 'deliveryManLogin']);
        Route::post('/login',                                           [company::class, 'login']);
        Route::post('/otp-verification',                                [AuthController::class, 'otpVerification']);
        Route::post('/resend-otp',                                      [AuthController::class, 'resendOTP']);
        Route::post('/password/email',                                  [AuthController::class, 'sendPasswordResetLinkEmail'])->middleware('throttle:5,1');
        Route::post('/password/reset',                                  [AuthController::class, 'resetPassword']);
        Route::get('/hub',                                              [HubController::class, 'index']);
        //general settings api
        Route::get('/general-settings',                                 [GeneralSettingCotroller::class, 'index']);
        Route::get('/all-currencies',                                   [GeneralSettingCotroller::class, 'currencies']);

        Route::group(['middleware'=> ['auth:sanctum']], function () {
            Route::get('/refresh',                                      [AuthController::class, 'refresh']);
            Route::get('/dashboard',                                    [DashboardController::class, 'index']);
            Route::get('/dashboard/filter',                             [DashboardController::class, 'filter']);
            Route::get('/profile',                                      [AuthController::class, 'profile']);
            Route::post('/profile/update',                              [AuthController::class,'profileUpdate']);
            //push notificatio
            Route::post('fcm-subscribe',                                [PushNotificationController::class, 'fcmSubscribe']);
            Route::post('fcm-unsubscribe',                              [PushNotificationController::class, 'fcmUnsubscribe']);

            Route::put('/update-password',                              [AuthController::class,'updatePassword']);
            Route::post('/sign-out',                                    [AuthController::class, 'logout']);

            Route::get('/settings/cod-charges',                         [SettingsController::class,'codCharges']);
            Route::get('/settings/delivery-charges',                    [SettingsController::class,'deliveryCharges']);


            Route::get('shops/index',                                   [ShopsController::class,'index']);
            Route::post('shops/store',                                  [ShopsController::class,'store']);
            Route::get('shops/edit/{id}',                               [ShopsController::class,'edit']);
            Route::put('shops/update/{id}',                             [ShopsController::class,'update']);
            Route::delete('shops/delete/{id}',                          [ShopsController::class,'delete']);


            Route::get('/payment-accounts/index',                       [PaymentAccountController::class,'index']);
            Route::post('/payment-account/store',                       [PaymentAccountController::class,'store']);
            Route::get('/payment-account/edit/{id}',                    [PaymentAccountController::class,'edit']);
            Route::put('/payment-account/update',                       [PaymentAccountController::class,'update']);
            Route::delete('/payment-account/delete/{id}',               [PaymentAccountController::class,'delete']);


            Route::get('/account-transaction/index',                    [AccountTransactionController::class,'index']);
            Route::post('/account-transaction/filter',                  [AccountTransactionController::class,'filter']);


            Route::get('/statements/index',                             [StatementsController::class,'index']);
            Route::post('/statements/filter',                           [StatementsController::class,'filter']);


            Route::get('payment-request/index',                         [PaymentRequestController::class,'index']);
            Route::get('payment-request/create',                        [PaymentRequestController::class,'create']);
            Route::post('payment-request/store',                        [PaymentRequestController::class,'store']);
            Route::get('payment-request/edit/{id}',                     [PaymentRequestController::class,'edit']);
            Route::put('payment-request/update/{id}',                   [PaymentRequestController::class,'update']);
            Route::delete('payment-request/delete/{id}',                [PaymentRequestController::class,'delete']);


            Route::get('fraud/index',                                   [FraudController::class,'index']);
            Route::post('fraud/store',                                  [FraudController::class,'store']);
            Route::get('fraud/edit/{id}',                               [FraudController::class,'edit']);
            Route::put('fraud/update/{id}',                             [FraudController::class,'update']);
            Route::delete('fraud/delete/{id}',                          [FraudController::class,'destroy']);
            Route::post('fraud/check',                                  [FraudController::class,'check']);

            Route::get('news-offer/index',                              [NewsOfferController::class,'index']);

            Route::get('support/index',                                 [SupportController::class,'index']);
            Route::get('support/create',                                [SupportController::class,'create']);
            Route::post('support/store',                                [SupportController::class,'store']);
            Route::get('support/edit/{id}',                             [SupportController::class,'edit']);
            Route::put('support/update/{id}',                           [SupportController::class,'update']);
            Route::delete('support/delete/{id}',                        [SupportController::class,'destroy']);
            Route::get('support/view/{id}',                             [SupportController::class,'view']);
            Route::post('support/reply',                                [SupportController::class,'supportReply']);

            Route::get('parcel/index',                                  [ParcelController::class,'index']);
         Route::post('parcel/delivery-category',                        [ParcelController::class, 'deliveryWeight'])->name('parcel.deliveryCategory.deliveryWeight');
            Route::get('parcel/create',                                 [ParcelController::class,'create']);
             Route::post('/parcels/{id}/verify-weight', [ParcelController::class, 'verifyWeight']);
            Route::post('parcel/store',                                 [ParcelController::class,'store']);
             Route::post('parcel/calculateDelivery',                                [ParcelController::class,'calculateDelivery']);
            Route::post('parcel/delivery-category',                 [ParcelController::class, 'deliveryWeight'])->name('parcel.deliveryCategory.deliveryWeight');
            Route::get('parcel/details/{id}',                           [ParcelController::class,'details']);
            Route::get('parcel/edit/{id}',                              [ParcelController::class,'edit']);
            Route::put('parcel/update/{id}',                            [ParcelController::class,'update']);
            Route::get('parcel/logs/{id}',                              [ParcelController::class,'logs']);
            Route::get('parcel/filter',                                 [ParcelController::class,'filter']);
            Route::get('parcel/{id}/status/{statusId}',                 [ParcelController::class,'statusUpdate']);
            Route::delete('parcel/delete/{id}',                         [ParcelController::class,'destroy']);

            //My wallet and recharge
            Route::get('merchant/wallet',                               [MyWalletController::class, 'index']);
            Route::post('merchant/wallet/recharge-add',                 [MyWalletController::class, 'rechargeAdd']);


            // update v1.2
            Route::get('/dashboard/balance-details',                    [DashboardController::class, 'balanceDetails']);
            Route::get('/dashboard/available-parcels',                  [DashboardController::class, 'availableParcels']);
            Route::get('/invoice-list/index',                           [InvoiceController::class,   'invoiceLists']);
            Route::get('/invoice-details/{id}',                         [InvoiceController::class,   'invoiceDetails']);
            Route::get('parcel/all/status',                             [ParcelController::class,    'parcelAllStatus']);
            Route::get('status-wise/parcel/list/{status}',              [ParcelController::class,    'statusWiseParcelList']);
            Route::get('analytics' ,                                    [AnalyticsController::class, 'index']);
            Route::post('statement-reports',                            [ReportController::class,    'TotalSummeryStatementReports']);


            //deliveryman
            Route::get('deliveryman/parcel/index',                      [DeliveryManParcelController::class,'index']);
            Route::get('deliveryman/parcel/details/{id}',               [DeliveryManParcelController::class,'details']);
            Route::post('deliveryman/parcel/delivered/{id}',            [DeliveryManParcelController::class,'parcelDelivered']);
            Route::post('deliveryman/parcel/partial-delivered/{id}',    [DeliveryManParcelController::class,'parcelPartialDelivered']);

            Route::get('deliveryman/income-expense',                    [DeliveryManIncomeExpenseController::class,'deliverymanIncomeExpense']);


            Route::get('deliveryman/dashboard',                          [DeliverymanController::class,'dashboard']);
            Route::get('deliveryman/profile',                           [DeliverymanController::class,'profile']);
            Route::get('deliveryman/payment-logs',                      [DeliverymanController::class,'paymentLogs']);
            Route::get('deliveryman/parcel-payment-logs',               [DeliverymanController::class,'parcelPaymentLogs']);

            Route::get('deliveryman/parcel-status',                     [DeliverymanController::class,'parcelStatus']);
            Route::post('deliveryman/parcel-status-update',              [DeliverymanController::class,'parcelStatusUpdate']);

            //company
            //1.auth
            Route::post('/logoutMar',                                        [company::class, 'logout']);
            Route::get('/profileMar',                                        [company::class, 'me']);
            Route::post('/profileMar',                                       [company::class, 'update']);
            Route::post('/profile/passwordMar',                               [company::class, 'updatePassword']);
            Route::post('/refreshTokenMar',                                   [company::class, 'refreshToken']);
            Route::get('/DashboardCompany',                                   [company::class, 'DashboardCompany']);

            //2.Hub
            Route::get('/hubsMar',                                            [HubApiController::class, 'index']);             
            Route::post('/hubsMar',                                           [HubApiController::class, 'store']);             
            Route::post('/hubsMar/{id}',                                       [HubApiController::class, 'update']);        
            Route::delete('/hubsMar/{id}',                                    [HubApiController::class, 'destroy']);    
            Route::get('/hubsMar/{id}/view',                                  [HubApiController::class, 'view']);     
            Route::get('/hubsMar/map-data',                                   [HubApiController::class, 'mapData']);   

            //3.Merchant
            Route::get('/merchantsMar',                                       [MarchantApiController::class, 'index']);
            Route::get('/merchantMar/{id}',                                   [MarchantApiController::class, 'show']);
            Route::post('/merchantMar',                                       [MarchantApiController::class, 'store']);
            Route::post('/merchantMar/{id}',                                   [MarchantApiController::class, 'update']);
            Route::delete('/merchantMar/{id}',                                [MarchantApiController::class, 'destroy']);
            Route::get('/merchantMar/{id}/change-status',                     [MarchantApiController::class, 'changeStatus']);

            //4.WalletParcelController1
            Route::get('/walletsMar',                                                [WalletApiController::class, 'requestIndex']);
            Route::post('/walletMar/recharge',                                       [WalletApiController::class, 'adminstore']);
            Route::post('/walletMar/approve/{id}',                                    [WalletApiController::class, 'approve']);
            Route::post('/walletMar/reject/{id}',                                     [WalletApiController::class, 'reject']);
            Route::delete('/walletMar/delete/{id}',                                  [WalletApiController::class, 'delete']);
            
            //5.parcel

            Route::get('new/parcel/index',                          [ParcelController1::class, 'index1'])->name('api.parcel.index');
            Route::get('new/parcel/create',                         [ParcelController1::class, 'create1'])->name('api.parcel.create');
            Route::post('new/parcel/store',                         [ParcelController1::class, 'store1'])->name('api.parcel.store');
            Route::post('new/parcel/update/{id}',                         [ParcelController1::class, 'update1'])->name('api.parcel.update1');
            Route::post('new/parcel/status-update/{id}', [ParcelController1::class, 'statusUpdate1']);
            Route::get('new/parcel/statusByType', [ParcelController::class, 'parcelAllStatus1']);
            Route::post('new/parcel/getdeliveryman', [ParcelController1::class, 'getdeliveryman']);
            Route::post('new/parcel/deliver-parcel', [ParcelController::class, 'deliverParcel']);


        //6.DelivaryMan
            Route::get('deliverymanMar',                                            [DeliverymanApiController::class, 'index']);
            Route::get('deliverymanMar/filter',                                     [DeliverymanApiController::class, 'filter']);
            Route::post('deliverymanMar',                                           [DeliverymanApiController::class, 'store']);
            Route::get('deliverymanMar/{id}',                                       [DeliverymanApiController::class, 'show']);
            Route::post('deliverymanMar/{id}',                                       [DeliverymanApiController::class, 'update']);
            Route::delete('deliverymanMar/{id}',                                    [DeliverymanApiController::class, 'destroy']);
       //MyWallet
         Route::get('/wallet', [ApiMyWalletController::class, 'show']);
         Route::get('/wallet/{type}/transactions', [ApiMyWalletController::class, 'transactions']);
         Route::get('/my-wallet-transactions', [ApiMyWalletController::class, 'getMyTransactions']);
       
       //
            });
           });
            
            
        Route::post('deliveryman/parcel-location-update',            [DeliverymanController::class, 'parcelLocationUpdate']);

    });
    Route::get('customer/installation',                               [InstallerController::class,'customerInstallation']);
    //frontend api
    Route::get('parcel/tracking/{tracking_id}',                         [ParcelController::class,'parcelTrackingLogs']);
    Route::post('/contact-us',                                          [ParcelController::class,'ContactUs']);
    Route::post('/subscribe',                                           [ParcelController::class,'subscribe']);
    Route::get('/delivery-charges',                                     [ParcelController::class, 'DeliveryCharges']);



