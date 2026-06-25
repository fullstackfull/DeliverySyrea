<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use App\Models\MyWallet;
use App\Models\WalletTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WebWalletController extends Controller
{
public function index1(Request $request)
{
    $currentUser = auth()->user();
    $currentCompanyId = $currentUser->company_id;

    // ========== 1) محافظ الشركة نفسها (Company Wallets) ==========
    $companyWalletsQuery = MyWallet::with('user');
    
    $companyWalletsQuery->whereHas('user', function ($q) use ($currentCompanyId) {
        $q->where('user_type', 1) 
          ->where('company_id', $currentCompanyId);
    });

    if ($request->filled('company_wallet_type')) {
        $companyWalletsQuery->where('type', $request->company_wallet_type);
    }

    if ($request->filled('company_status')) {
        $companyWalletsQuery->where('status', $request->company_status);
    }

    $companyWallets = $companyWalletsQuery->orderBy('id', 'desc')->paginate(10, ['*'], 'company_page');

    // ========== 1.5) جلب الأشخاص التابعين للشركة (للفلتر) ==========
   $subordinateUsers = \App\Models\User::where('company_id', $currentCompanyId)
    ->select('id', 'name')
    ->get();

    // ========== 2) محافظ الأشخاص التابعين (Subordinate Users Wallets) ==========
    $walletsQuery = MyWallet::with('user');

    if ($currentCompanyId) {
    $walletsQuery->whereHas('user', function ($q) use ($currentCompanyId, $request) {
        $q->where('company_id', $currentCompanyId);
        if (!$request->filled('subordinate_id')) {
            $q->where('user_type', '!=', 1); 
        }
    });
    }

    if ($request->filled('user_governorate')) {
        $walletsQuery->whereHas('user', function ($q) use ($request) {
            $q->where('governorate', $request->user_governorate);
        });
    }

    if ($request->filled('date')) {
        try {
            $dates = explode(' - ', $request->date);
            if (count($dates) === 2) {
                $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
                $endDate   = Carbon::parse(trim($dates[1]))->endOfDay();
                $walletsQuery->whereBetween('created_at', [$startDate, $endDate]);
            }
        } catch (\Exception $e) {}
    }

    if ($request->filled('wallet_type')) {
        $walletsQuery->where('type', $request->wallet_type);
    }

    if ($request->filled('status')) {
        $walletsQuery->where('status', $request->status);
    }

    if ($request->filled('merchant_id')) {
        $walletsQuery->where('user_id', $request->merchant_id);
    }

    // [جديد] فلتر المحافظ حسب الشخص التابع المختار
    if ($request->filled('subordinate_id')) {
        $walletsQuery->where('user_id', $request->subordinate_id);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $walletsQuery->whereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $wallets = $walletsQuery->orderBy('id', 'desc')->paginate(15);

    // ========== 3) فلترة المعاملات ==========
    $transactionsQuery = WalletTransaction::with(['user', 'myWallet']);

    if ($currentCompanyId) {
        $transactionsQuery->whereHas('user', function ($q) use ($currentCompanyId) {
            $q->where('company_id', $currentCompanyId);
        });
    }

    if ($request->filled('user_governorate')) {
        $transactionsQuery->whereHas('user', function ($q) use ($request) {
            $q->where('governorate', $request->user_governorate);
        });
    }

    if ($request->filled('date')) {
        try {
            $dates = explode(' - ', $request->date);
            if (count($dates) === 2) {
                $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
                $endDate   = Carbon::parse(trim($dates[1]))->endOfDay();
                $transactionsQuery->whereBetween('created_at', [$startDate, $endDate]);
            }
        } catch (\Exception $e) {}
    }

    if ($request->filled('wallet_type')) {
        $transactionsQuery->whereHas('myWallet', function ($q) use ($request) {
            $q->where('type', $request->wallet_type);
        });
    }

    if ($request->filled('status')) {
        $transactionsQuery->whereHas('myWallet', function ($q) use ($request) {
            $q->where('status', $request->status);
        });
    }

    if ($request->filled('merchant_id')) {
        $transactionsQuery->where('user_id', $request->merchant_id);
    }

    // [جديد] فلتر الحركات حسب الشخص التابع المختار
    if ($request->filled('subordinate_id')) {
        $transactionsQuery->where('user_id', $request->subordinate_id);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $transactionsQuery->where(function ($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%")
              ->orWhereHas('user', function ($q2) use ($search) {
                  $q2->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }

    $transactions = $transactionsQuery->orderBy('id', 'desc')->paginate(15);

    $companyStatsQuery = MyWallet::query();
    if ($currentCompanyId) {
        $companyStatsQuery->whereHas('user', function ($q) use ($currentCompanyId) {
            $q->where('user_type', 1)
              ->where('company_id', $currentCompanyId);
        });
    }
    
    $companyTotalBalance = (clone $companyStatsQuery)->sum('balance');
    $companyActiveCount = (clone $companyStatsQuery)->where('status', 'active')->count();

    $statsWalletsQuery = MyWallet::query();
    if ($currentCompanyId) {
    $statsWalletsQuery->whereHas('user', function ($q) use ($currentCompanyId, $request) {
        $q->where('company_id', $currentCompanyId);
                if (!$request->filled('subordinate_id')) {
            $q->where('user_type', '!=', 1);
        }
    });
}

    if ($request->filled('user_governorate')) {
        $statsWalletsQuery->whereHas('user', function ($q) use ($request) {
            $q->where('governorate', $request->user_governorate);
        });
    }

    if ($request->filled('date')) {
        try {
            $dates = explode(' - ', $request->date);
            if (count($dates) === 2) {
                $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
                $endDate   = Carbon::parse(trim($dates[1]))->endOfDay();
                $statsWalletsQuery->whereBetween('created_at', [$startDate, $endDate]);
            }
        } catch (\Exception $e) {}
    }

    if ($request->filled('wallet_type')) {
        $statsWalletsQuery->where('type', $request->wallet_type);
    }

    if ($request->filled('status')) {
        $statsWalletsQuery->where('status', $request->status);
    }

    if ($request->filled('merchant_id')) {
        $statsWalletsQuery->where('user_id', $request->merchant_id);
    }

    // [جديد] فلتر الإحصائيات حسب الشخص التابع المختار
    if ($request->filled('subordinate_id')) {
        $statsWalletsQuery->where('user_id', $request->subordinate_id);
    }

    $totalBalance = (clone $statsWalletsQuery)->sum('balance');
    $activeWalletsCount = (clone $statsWalletsQuery)->where('status', 'active')->count();
    $frozenWalletsCount = (clone $statsWalletsQuery)->where('status', 'frozen')->count();

    $walletIdsForStats = (clone $statsWalletsQuery)->pluck('id');

    $totalCredit = WalletTransaction::whereIn('my_wallet_id', $walletIdsForStats)
        ->where('operation_type', 'credit')
        ->sum('amount');

    $totalDebit = WalletTransaction::whereIn('my_wallet_id', $walletIdsForStats)
        ->where('operation_type', 'debit')
        ->sum('amount');

    // ========== 5) إرجاع الفيو ==========
    return view('backend.wallet_request.index1', compact(
        'companyWallets',
        'wallets',
        'transactions',
        'companyTotalBalance',
        'companyActiveCount',
        'totalBalance',
        'activeWalletsCount',
        'frozenWalletsCount',
        'totalCredit',
        'totalDebit',
        'subordinateUsers' // [جديد] تمرير قائمة الأشخاص التابعين للفيو
    ));
}

public function myWallet(Request $request)
{
    $currentUser = auth()->user();

    // جلب جميع محافظ التاجر الحالي
    $wallets = MyWallet::where('user_id', $currentUser->id)
        ->orderBy('id', 'desc')
        ->get();

    // إذا لم يكن لدى التاجر أي محفظة
    if ($wallets->isEmpty()) {
        return view('backend.wallets.merchant_show', [
            'wallets' => collect(),
            'walletTransactions' => collect(),
            'totalCredit' => 0,
            'totalDebit' => 0,
        ]);
    }

    // جلب معرفات جميع المحافظ
    $walletIds = $wallets->pluck('id');

    // استعلام الحركات مع الفلاتر (لكل المحافظ)
    $transactionsQuery = WalletTransaction::with('myWallet')
        ->whereIn('my_wallet_id', $walletIds)
        ->orderBy('id', 'desc');

    // فلتر محفظة معينة
    if ($request->filled('wallet_id')) {
        $transactionsQuery->where('my_wallet_id', $request->wallet_id);
    }

    // فلتر نوع العملية
    if ($request->filled('operation_type')) {
        $transactionsQuery->where('operation_type', $request->operation_type);
    }

    // فلتر الفئة
    if ($request->filled('category')) {
        $transactionsQuery->where('category', $request->category);
    }

    // فلتر التاريخ
    if ($request->filled('date')) {
        try {
            $dates = explode(' - ', $request->date);
            if (count($dates) === 2) {
                $startDate = Carbon::parse(trim($dates[0]))->startOfDay();
                $endDate   = Carbon::parse(trim($dates[1]))->endOfDay();
                $transactionsQuery->whereBetween('created_at', [$startDate, $endDate]);
            }
        } catch (\Exception $e) {}
    }

    // فلتر البحث
    if ($request->filled('search')) {
        $search = $request->search;
        $transactionsQuery->where(function ($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%")
              ->orWhere('reference', 'like', "%{$search}%");
        });
    }

    $transactions = $transactionsQuery->paginate(15);

    // إحصائيات لكل محفظة
    $walletStats = [];
    foreach ($wallets as $wallet) {
        $walletStats[$wallet->id] = [
            'totalCredit' => WalletTransaction::where('my_wallet_id', $wallet->id)
                ->where('operation_type', 'credit')
                ->sum('amount'),
            'totalDebit' => WalletTransaction::where('my_wallet_id', $wallet->id)
                ->where('operation_type', 'debit')
                ->sum('amount'),
        ];
    }

    // إحصائيات إجمالية
    $totalCredit = WalletTransaction::whereIn('my_wallet_id', $walletIds)
        ->where('operation_type', 'credit')
        ->sum('amount');

    $totalDebit = WalletTransaction::whereIn('my_wallet_id', $walletIds)
        ->where('operation_type', 'debit')
        ->sum('amount');

    $totalBalance = $wallets->sum('balance');

    return view('backend.wallet_request.show', compact(
        'wallets',
        'transactions',
        'walletStats',
        'totalCredit',
        'totalDebit',
        'totalBalance'
    ));
}
// ========== عرض نموذج شحن المحفظة ==========
public function rechargeWalletForm(Request $request)
{
    $currentUser = auth()->user();
    
    // جلب محافظ التاجر الحالي
    $wallets = MyWallet::where('user_id', $currentUser->id)
        ->orderBy('id', 'desc')
        ->get();

    if ($wallets->isEmpty()) {
        return redirect()->back()->with('error', 'You don\'t have any wallets to recharge.');
    }

    return view('backend.wallet_request.recharge', compact('wallets'));
}

// ========== معالجة عملية شحن المحفظة ==========
public function rechargeWallet(Request $request)
{
    // التحقق من صحة البيانات
    $request->validate([
        'wallet_id' => 'required|exists:my_wallets,id',
        'amount' => 'required|numeric|min:1',
        'payment_method' => 'required|in:cash,online,bank_transfer',
        'reference' => 'nullable|string|max:255',
        'notes' => 'nullable|string|max:500',
    ]);

    $currentUser = auth()->user();
    $wallet = MyWallet::where('id', $request->wallet_id)
        ->where('user_id', $currentUser->id) // التأكد أن المحفظة ملك التاجر
        ->firstOrFail();

    // التحقق من حالة المحفظة
    if ($wallet->status !== 'active') {
        return redirect()->back()
            ->with('error', 'Cannot recharge a frozen wallet.')
            ->withInput();
    }

    $amount = (float) $request->amount;
    $newBalance = $wallet->balance + $amount;

    // تحديث رصيد المحفظة
    $wallet->update(['balance' => $newBalance]);

    // تسجيل الحركة
    WalletTransaction::create([
        'my_wallet_id' => $wallet->id,
        'user_id' => $currentUser->id,
        'amount' => $amount,
        'operation_type' => 'credit',
        'category' => 'wallet_recharge',
        'balance_after' => $newBalance,
        'description' => 'Wallet Recharge via ' . ucfirst(str_replace('_', ' ', $request->payment_method)),
        'reference' => $request->reference ?? 'RECHARGE-' . time(),
        'status' => 'completed',
    ]);

    return redirect()->route('wallet.request.show')
    ->with('success', 'Wallet recharged successfully! Amount: ' . number_format($amount, 2));
}
// ========== عرض نموذج شحن محفظة تابع (شحن يدوي من الشركة) ==========
public function companyRechargeForm(Request $request)
{
    $currentUser = auth()->user();
    $currentCompanyId = $currentUser->company_id;

    if (!$currentCompanyId) {
        return redirect()->back()->with('error', 'لا توجد شركة مرتبطة بحسابك.');
    }

    // جلب جميع الأشخاص التابعين للشركة (ميرشنت + ديلفري)
    $subordinates = User::where('company_id', $currentCompanyId)
        ->whereIn('user_type', [2, 3]) // 2 = merchant, 3 = delivery (عدّل حسب قيمك)
        ->select('id', 'name', 'user_type')
        ->orderBy('name')
        ->get();

    // إذا تم اختيار تابع معين عبر AJAX أو عند إعادة العرض، جلب محافظه
    $selectedUserWallets = collect();
    if ($request->filled('subordinate_user_id')) {
        $selectedUserWallets = MyWallet::where('user_id', $request->subordinate_user_id)
            ->orderBy('id', 'desc')
            ->get();
    }

    return view('backend.wallet_request.company_recharge', compact(
        'subordinates',
        'selectedUserWallets'
    ));
}

// ========== معالجة شحن محفظة تابع من الشركة ==========
// ========== معالجة شحن محفظة تابع من الشركة ==========
public function companyRechargeWallet(Request $request)
{
    $currentUser = auth()->user();
    $currentCompanyId = $currentUser->company_id;

    if (!$currentCompanyId) {
        return redirect()->back()->with('error', 'No company associated with your account.');
    }

    // التحقق من صحة البيانات
    $request->validate([
        'subordinate_user_id' => 'required|integer',
        'wallet_id'           => 'required|exists:my_wallets,id',
        'amount'              => 'required|numeric|min:0.01',
        'payment_method'      => 'required|in:cash,online,bank_transfer,company_credit',
        'reference'           => 'nullable|string|max:255',
        'notes'               => 'nullable|string|max:500',
    ]);

    // التأكد أن التابع ينتمي لهذه الشركة
    $subordinate = User::where('id', $request->subordinate_user_id)
        ->where('company_id', $currentCompanyId)
        ->whereIn('user_type', [2, 3])
        ->first();

    if (!$subordinate) {
        return redirect()->back()
            ->with('error', 'The selected user does not belong to your company.')
            ->withInput();
    }

    // التأكد أن المحفظة ملك هذا التابع
    $wallet = MyWallet::where('id', $request->wallet_id)
        ->where('user_id', $subordinate->id)
        ->firstOrFail();

    // التحقق من حالة المحفظة
    if ($wallet->status !== 'active') {
        return redirect()->back()
            ->with('error', 'Cannot recharge a frozen wallet.')
            ->withInput();
    }

    $amount     = (float) $request->amount;
    $newBalance = $wallet->balance + $amount;

    // تحديث رصيد المحفظة
    $wallet->update(['balance' => $newBalance]);

    // تسجيل الحركة
    WalletTransaction::create([
        'my_wallet_id'   => $wallet->id,
        'user_id'        => $subordinate->id,
        'amount'         => $amount,
        'operation_type' => 'credit',
        'category'       => 'company_recharge',
        'balance_after'  => $newBalance,
        'description'    => 'Manual recharge from company via ' . ucfirst(str_replace('_', ' ', $request->payment_method))
                            . ($request->notes ? ' - Notes: ' . $request->notes : ''),
        'reference'      => $request->reference ?? 'COMPANY-RECHARGE-' . time(),
        'status'         => 'completed',
    ]);

    // ✅ التعديل: إعادة التوجيه إلى صفحة الفهرس بدلاً من البقاء في نفس الصفحة
    return redirect()->route('wallet.request.index1')
        ->with('success', 'Wallet recharged successfully! Amount: ' . number_format($amount, 2));
}
// ========== جلب محافظ شخص معين عبر AJAX ==========
public function getUserWallets($userId)
{
    $currentUser = auth()->user();
    $currentCompanyId = $currentUser->company_id;

    // التأكد أن التابع ينتمي لهذه الشركة
    $user = User::where('id', $userId)
        ->where('company_id', $currentCompanyId)
        ->whereIn('user_type', [2, 3])
        ->first();

    if (!$user) {
        return response()->json(['wallets' => []], 403);
    }

    $wallets = MyWallet::where('user_id', $userId)
        ->select('id', 'type', 'currency', 'balance', 'status')
        ->orderBy('id', 'desc')
        ->get();

    return response()->json(['wallets' => $wallets]);
}
}
