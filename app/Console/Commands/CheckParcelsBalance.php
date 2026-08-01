<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Parcel_status;
use App\Models\Backend\Parcel;
use App\Models\MyWallet;
use Carbon\Carbon;
use App\Http\Services\WalletService;
class CheckParcelsBalance extends Command
{
    protected $signature = 'parcels:check-balance {--dry-run : تشغيل وضع المحاكاة بدون تعديل البيانات فعلياً}';
    protected $description = 'فحص الطلبات كل ساعة - إذا الرصيد كافي يخصم، إذا بعد 24 ساعة الرصيد مش كافي يلغي الطلب';
        protected $walletService;

    public function __construct(WalletService $walletService)
    {
        parent::__construct();
        $this->walletService = $walletService;
    }
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        if ($isDryRun) {
            $this->warn('⚠️ وضع المحاكاة مفعل: لن يتم تعديل أي بيانات في قاعدة البيانات، فقط التسجيل في اللوغ.');
            Log::warning('=== بدء فحص رصيد الطلبات (وضع المحاكاة DRY RUN) ===');
        } else {
            $this->info('=== بدء فحص رصيد الطلبات ===');
            Log::info('=== بدء فحص رصيد الطلبات ===');
        }

        $parcelsStatuses = Parcel_status::where('parcel_created', 0)
            ->where('status', 'onhand')
            ->get();

        $this->info('عدد الطلبات المراد فحصها: ' . $parcelsStatuses->count());
        Log::info('عدد الطلبات المراد فحصها: ' . $parcelsStatuses->count());

        $updatedCount = 0;
        $cancelledCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($parcelsStatuses as $parcelStatus) {
            $this->info("🔍 جاري فحص الطلب رقم (order_id): " . $parcelStatus->order_id);
            
            try {
                // 1. جلب معلومات البارسيل
                $parcel = Parcel::where('invoice_no', $parcelStatus->order_id)->first();

                if (!$parcel) {
                    $msg = 'لم يتم العثور على البارسيل للطلب: ' . $parcelStatus->order_id;
                    $this->warn("⛔ " . $msg);
                    Log::warning($msg);
                    continue;
                }

                $merchantID = $parcel->merchant_id ?? null;
                //$requiredAmount = $parcel->delivery_charge ?? 0;
                $requiredAmount = $parcelStatus->required_amount ?? 0;
                if (!$merchantID || $requiredAmount <= 0) {
                    $msg = 'بيانات غير صحيحة للطلب (merchant_id فارغ أو الشحن صفر): ' . $parcelStatus->order_id;
                    $this->warn("⛔ " . $msg);
                    Log::warning($msg, ['parcel_id' => $parcel->id]);
                    continue;
                }

                // 2. جلب بيانات التاجر والمحفظة
                $merchantData = DB::table('merchants')->where('id', $merchantID)->first();

                if (!$merchantData || !$merchantData->user_id) {
                    $this->warn("⛔ لم يتم العثور على مستخدم (user_id) مرتبط بالتاجر رقم: {$merchantID}");
                    Log::warning("فشل العثور على user_id للتاجر", ['merchant_id' => $merchantID]);
                    continue;
                }

                $targetUserID = $merchantData->user_id;
                $wallet = MyWallet::where('user_id', $targetUserID)
                    ->where('type', 'recharge')
                    ->where('currency', 'USD')
                    ->first();

                $currentBalance = $wallet ? $wallet->balance : 0;

                // 3. حساب الوقت اللي مر منذ إنشاء الطلب
                $createdAt = Carbon::parse($parcelStatus->created_at);
                $now = Carbon::now();
                $hoursPassed = $createdAt->diffInHours($now);
                $isExpired = $hoursPassed >= 24;

                $this->info("   💰 الرصيد الحالي: {$currentBalance} | المطلوب: {$requiredAmount}");
                $this->info("   ⏰ الوقت المنقضي: {$hoursPassed} ساعة | الحد الأقصى: 24 ساعة");

                Log::info("فحص الطلب {$parcelStatus->order_id}", [
                    'merchant_id' => $merchantID,
                    'target_user_id' => $targetUserID,
                    'المبلغ_المطلوب' => $requiredAmount,
                    'الرصيد_الحالي' => $currentBalance,
                    'الوقت_المنقضي' => $hoursPassed . ' ساعة',
                    'منتهي_الصلاحية' => $isExpired
                ]);

                // 4. اتخاذ القرار
                if ($currentBalance >= $requiredAmount) {
                    // ✅ الرصيد كافي - تحديث ومعالجة
                    $this->info("   🟢 الرصيد كافي! جاري التحديث والخصم...");
                    
                    if ($isDryRun) {
                        Log::info("🟡 [DRY RUN] كان سيتم خصم {$requiredAmount} وتحديث حالة الطلب {$parcelStatus->order_id}");
                        $updatedCount++;
                        continue;
                    }

//                     DB::beginTransaction();
//                     try {
//                         // $newBalance = $currentBalance - $requiredAmount;
                        
//                         // if ($wallet) {
//                         //     $wallet->update(['balance' => $newBalance]);
//                         // }
//                        $this->walletService->deduct(
//     $targetUserID,
//     $requiredAmount,
//     'parcel_delivery_fee_delayed',
//     $parcel->id,
//     Parcel::class,
//     'خصم متأخر لرسوم شحن طرد بعد توفر الرصيد',
//     'recharge'
// );
//                         $parcelStatus->update([
//                             'parcel_created' => 1,
//                             'status' => 'processing',
//                             'required_amount' => 0, 
//                             'updated_at' => now(),
//                         ]);
//                       // $parcel->update(['is_visible' => 1]);
//                       \DB::table('parcels')
//                             ->where('id', $parcel->id)
//                             ->update(['is_visible' => 1]);
//                         DB::commit();
//                         $updatedCount++;
//                         $this->info("   ✅ تم تحديث الطلب بنجاح!");

//                     } catch (\Exception $e) {
//                         DB::rollBack();
//                         $this->error("   ❌ خطأ أثناء التحديث: " . $e->getMessage());
//                         Log::error("خطأ في تحديث الطلب {$parcelStatus->order_id}: " . $e->getMessage());
//                         $errorCount++;
//                     }
                                    DB::beginTransaction();
                    try {
                        $this->info("🔹 [1/4] جاري خصم المبلغ...");
                        $this->walletService->deduct(
                            $targetUserID,
                            $requiredAmount,
                            'parcel_delivery_fee_delayed',
                            $parcel->id,
                            Parcel::class,
                            'خصم متأخر لرسوم شحن طرد بعد توفر الرصيد',
                            'recharge'
                        );

                        $this->info("🔹 [2/4] جاري تحديث حالة الطلب في parcel_statuses...");
                        $parcelStatus->update([
                            'parcel_created' => 1,
                            'status' => 'processing',
                            'required_amount' => 0, 
                            'updated_at' => now(),
                        ]);

                        $this->info("🔹 [3/4] جاري تحديث is_visible مباشرة عبر SQL Raw (بناءً على invoice_no)...");
                        
                        // 1. تفعيل تسجيل استعلامات SQL لرصد ما يحدث فعلياً
                        \DB::enableQueryLog();

                        // 2. تنفيذ تحديث مباشر وخام يتجاوز أي Model Observers أو Activity Log
                        $orderIdForUpdate = $parcelStatus->order_id;
                        \DB::statement("UPDATE parcels SET is_visible = 1 WHERE invoice_no = ?", [$orderIdForUpdate]);

                        // 3. استخراج واستعلامات SQL التي تم تنفيذها للتو
                        $queries = \DB::getQueryLog();
                        $this->info("📝 استعلام SQL المنفذ: " . ($queries[count($queries)-1]['query'] ?? 'Not found'));
                        
                        // تسجيل الاستعلام في ملف اللوغ للمراجعة
                        \Log::info("SQL UPDATE QUERY EXECUTED", [
                            'invoice_no' => $orderIdForUpdate,
                            'query' => $queries
                        ]);

                        // 4. فحص فوري من قاعدة البيانات بعد التنفيذ مباشرة
                        $directCheck = \DB::table('parcels')
                            ->where('invoice_no', $orderIdForUpdate)
                            ->value('is_visible');
                            
                        $this->info("🔍 قيمة is_visible في الداتا بيز الآن (عبر invoice_no): " . $directCheck);

                        $this->info("🔹 [4/4] جاري عمل Commit...");
                        DB::commit();
                        
                        $updatedCount++;
                        $this->info("🎉 تم تحديث الطلب وإظهاره بنجاح!");

                    } catch (\Exception $e) {
                        DB::rollBack();
                        $this->error("❌❌❌ حدث خطأ وتم التراجع (Rollback): " . $e->getMessage());
                        \Log::error("فشل تحديث الطلب: " . $e->getMessage() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
                        $errorCount++;
                    }
                } else {
                    // 🔴 الرصيد غير كافي
                    if ($isExpired) {
                        // ⏰ انتهى الوقت (24 ساعة) - إلغاء الطلب
                        $this->warn("   ⏰ انتهى وقت الانتظار (24 ساعة) - سيتم إلغاء الطلب");
                        
                        if ($isDryRun) {
                            Log::info("🟡 [DRY RUN] كان سيتم إلغاء الطلب {$parcelStatus->order_id} بعد {$hoursPassed} ساعة");
                            $cancelledCount++;
                            continue;
                        }

                        try {
                            $parcelStatus->update([
                                'parcel_created' => 0,  // يضل صفر
                                'status' => 'cancelled', // يتغير لـ cancelled
                                'updated_at' => now(),
                            ]);

                            $cancelledCount++;
                            $this->info("   ❌ تم إلغاء الطلب بنجاح (parcel_created = 0)");
                            Log::info("❌ تم إلغاء الطلب {$parcelStatus->order_id} بعد {$hoursPassed} ساعة", [
                                'parcel_created' => 0,
                                'status' => 'cancelled'
                            ]);

                        } catch (\Exception $e) {
                            $this->error("   ❌ خطأ أثناء الإلغاء: " . $e->getMessage());
                            Log::error("خطأ في إلغاء الطلب {$parcelStatus->order_id}: " . $e->getMessage());
                            $errorCount++;
                        }

                    } else {
                        //  لسه في وقت - تخطي وانتظار
                        $remainingHours = 24 - $hoursPassed;
                        $this->warn("   🟡 الرصيد غير كافي - سيتم التخطي (باقي {$remainingHours} ساعة)");
                        $skippedCount++;
                        Log::info("🟡 الطلب {$parcelStatus->order_id} - الرصيد غير كافي، باقي {$remainingHours} ساعة", [
                            'المطلوب' => $requiredAmount,
                            'المتوفر' => $currentBalance
                        ]);
                    }
                }

            } catch (\Exception $e) {
                $this->error(" خطأ عام في معالجة الطلب {$parcelStatus->order_id}: " . $e->getMessage());
                Log::error("خطأ عام في معالجة الطلب {$parcelStatus->order_id}: " . $e->getMessage());
                $errorCount++;
            }
        }

        Log::info('=== انتهاء الفحص ===', [
            'تم_فحصه' => $parcelsStatuses->count(),
            'تم_تحديثه' => $updatedCount,
            'تم_إلغاؤه' => $cancelledCount,
            'تم_تخطيه' => $skippedCount,
            'عدد_الأخطاء' => $errorCount
        ]);

        $this->info(" انتهى الفحص: تحديث: {$updatedCount} | إلغاء: {$cancelledCount} | تخطي: {$skippedCount} | أخطاء: {$errorCount}");
    }
}