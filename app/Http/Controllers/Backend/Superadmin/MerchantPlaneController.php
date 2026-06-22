<?php

namespace App\Http\Controllers\Backend\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Models\Backend\Setting;
use App\Models\MerchantPlan;
use App\Models\MerchantSubscription;
use App\Models\User;
use App\Repositories\Superadmin\Plan\PlanInterface;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Merchant_subscription;
class MerchantPlaneController extends Controller
{
   protected $repo;

    public function __construct(PlanInterface $repo)
    {
        $this->repo = $repo;
    }
    public function index()
    {
        $plans = $this->repo->get1();
        return view('backend.super-admin.merchant-plan.index', compact('plans'));
    }
    public function create()
    {
        return view('backend.super-admin.merchant-plan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parcel_count' => 'required|numeric|min:0',
            'deliveryman_count' => 'required|numeric|min:0',
            'days_count' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|numeric|in:0,1',
        ]);

        if ($this->repo->store1($request)) {
            Toastr::success('Merchant Plan created successfully.', 'Success');
            return redirect()->route('merchant-plan.index');
        } else {
            Toastr::error('Failed to create Merchant Plan.', 'Error');
            return redirect()->back()->withInput();
        }
    }
    public function edit($id)
    {
        $plan = $this->repo->getFind1($id);
        if (!$plan) {
            abort(404);
        }
        return view('backend.super-admin.merchant-plan.edit', compact('plan'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parcel_count' => 'required|numeric|min:0',
            'deliveryman_count' => 'required|numeric|min:0',
            'days_count' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|numeric|in:0,1',
        ]);

        if ($this->repo->update1($id, $request)) {
            Toastr::success('Merchant Plan updated successfully.', 'Success');
            return redirect()->route('merchant-plan.index');
        } else {
            Toastr::error('Failed to update Merchant Plan.', 'Error');
            return redirect()->back()->withInput();
        }
    }

    
    public function destroy($id)
    {
        if ($this->repo->delete1($id)) {
            Toastr::success('Merchant Plan deleted successfully.', 'Success');
            return redirect()->route('merchant-plan.index');
        } else {
            Toastr::error('Failed to delete Merchant Plan.', 'Error');
            return redirect()->back();
        }
    }

    
    public function subscription()
    {
        $plans = $this->repo->getActive1();
        return view('backend.merchant_panel.subscription.subscription', compact('plans'));
    }

   public function subscriptionHistory(Request $request)
   {
    $subscriptions = Merchant_subscription::with(['user', 'plan'])
        ->where('user_id', auth()->id()) 
        ->where(function ($query) use ($request) {
            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

    $merchants = User::where('user_type', \App\Enums\UserType::MERCHANT)->get();

    return view('backend.merchant_panel.subscription.subscription-history', compact('subscriptions', 'request', 'merchants'));
}

    //لم استخدمهم بعد سيستخدمو في اشتراك السترايب
    public function subscriptionPayment(Request $request)
    {
        // التحقق من وجود مفتاح Stripe
        $stripe_secret_key = Setting::where('company_id', 1)
            ->where('key', 'stripe_secret_key')
            ->first();

        if (!$stripe_secret_key || empty($stripe_secret_key->value)) {
            Toastr::error('Stripe is not configured. Please contact administrator.', 'Error');
            return redirect()->back();
        }

        // التحقق من وجود الباقة
        $plan = MerchantPlan::find($request->plan_id);
        if (!$plan) {
            Toastr::error('Plan not found.', 'Error');
            return redirect()->back();
        }

        // التحقق من أن المستخدم تاجر
        $user = Auth::user();
        if ($user->user_type != \App\Enums\UserType::MERCHANT) {
            Toastr::error('Only merchants can subscribe to merchant plans.', 'Error');
            return redirect()->back();
        }

        // إنشاء جلسة الدفع عبر Stripe
        \Stripe\Stripe::setApiKey($stripe_secret_key->value);

        try {
            $session = \Stripe\Checkout\Session::create([
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Merchant Subscription - ' . $plan->name,
                                'description' => $plan->description ?? 'Merchant subscription plan',
                            ],
                            'unit_amount' => (int)($plan->price * 100), // تحويل إلى cents
                        ],
                        'quantity' => 1,
                    ]
                ],
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'client_reference_id' => $user->id,
                'metadata' => [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'user_type' => 'merchant',
                ],
                'customer_email' => $user->email,
                'success_url' => route('merchant-subscription.success', [
                    'plan_id' => $plan->id,
                    'user_id' => $user->id,
                    'session_id' => '{CHECKOUT_SESSION_ID}'
                ]),
                'cancel_url' => route('merchant-subscription.cancel'),
            ]);

            return redirect()->to($session->url);

        } catch (\Exception $e) {
            \Log::error('Stripe Payment Error', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage()
            ]);
            Toastr::error('Payment processing failed. Please try again.', 'Error');
            return redirect()->back();
        }
    }

    /**
     * معالجة نجاح الدفع وإنشاء الاشتراك
     */
    public function StripePaymentSuccess(Request $request)
    {
        $user = Auth::user();
        $plan = MerchantPlan::find($request->plan_id);

        if (!$plan) {
            Toastr::error('Plan not found.', 'Error');
            return redirect()->route('merchant-subscription.subscription');
        }

        // التحقق من الدفع عبر Stripe
        if ($request->has('session_id')) {
            try {
                $stripe_secret_key = Setting::where('company_id', 1)
                    ->where('key', 'stripe_secret_key')
                    ->first();

                \Stripe\Stripe::setApiKey($stripe_secret_key->value);
                $session = \Stripe\Checkout\Session::retrieve($request->session_id);

                if ($session->payment_status !== 'paid') {
                    Toastr::error('Payment was not completed.', 'Error');
                    return redirect()->route('merchant-subscription.subscription');
                }

                $transactionId = $session->payment_intent;

            } catch (\Exception $e) {
                \Log::error('Stripe Verification Error', ['error' => $e->getMessage()]);
                $transactionId = null;
            }
        } else {
            $transactionId = null;
        }

        // إنشاء الاشتراك الجديد
        try {
            // إلغاء الاشتراكات السابقة (إذا وجدت)
            MerchantSubscription::where('user_id', $user->id)
                ->where('status', Status::ACTIVE)
                ->update(['status' => Status::INACTIVE]);

            // إنشاء اشتراك جديد
            $subscription = new MerchantSubscription();
            $subscription->user_id = $user->id;
            $subscription->merchant_plan_id = $plan->id;
            $subscription->start_date = Carbon::now()->toDateString();
            $subscription->expired_date = Carbon::now()->addDays($plan->days_count)->toDateString();
            $subscription->save();

            Toastr::success('Subscribed successfully! Your subscription is now active.', 'Success');
            return redirect()->route('merchant.dashboard');

        } catch (\Exception $e) {
            \Log::error('Subscription Creation Error', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage()
            ]);
            Toastr::error('Failed to create subscription. Please contact support.', 'Error');
            return redirect()->route('merchant-subscription.subscription');
        }
    }

    /**
     * معالجة إلغاء الدفع
     */
    public function StripePaymentCancel(Request $request)
    {
        Toastr::warning('Subscription was cancelled.', 'Cancelled');
        return redirect()->route('merchant-subscription.subscription');
    }

    /**
     * عرض تفاصيل الاشتراك الحالي للميرشنت
     */
    public function currentSubscription()
    {
        $user = Auth::user();
        
        $subscription = MerchantSubscription::with('plan')
            ->where('user_id', $user->id)
            ->where('status', Status::ACTIVE)
            ->where('expired_date', '>=', Carbon::now()->toDateString())
            ->first();

        return view('backend.merchant-subscription.current', compact('subscription'));
    }
   ///////////////////////////////////////////////
public function subscribeMerchant(Request $request, $merchant_id)
{
    $request->validate([
        'plan_id' => 'required|exists:merchant_plans,id',
        'start_date' => 'required|date',
        'expired_date' => 'required|date|after:start_date',
    ]);

    try {
        $currentUser = auth()->user();
                if (!in_array($currentUser->user_type, [\App\Enums\UserType::SUPER_ADMIN, \App\Enums\UserType::ADMIN])) {
            Toastr::error('You are not authorized to subscribe to the package.', 'error');
            return redirect()->back();
        }

        $merchantQuery = User::where('id', $merchant_id)
            ->where('user_type', \App\Enums\UserType::MERCHANT);

        if ($currentUser->user_type == \App\Enums\UserType::ADMIN) {
            $merchantQuery->where('company_id', $currentUser->company_id);
        }

        $merchant = $merchantQuery->first();

        if (!$merchant) {
            Toastr::error('The merchant is not present or is not affiliated with your company.', 'errror');
            return redirect()->back();
        }

        $plan = \App\Models\MerchantPlan::find($request->plan_id);
        if (!$plan || $plan->status != 1) {
            Toastr::error('The package is not available or is not activated.', 'error');
            return redirect()->back();
        }

        \App\Models\Merchant_subscription::where('user_id', $merchant->id);
        $subscription = new \App\Models\Merchant_subscription();
        $subscription->user_id = $merchant->id;
        $subscription->merchant_plan_id = $request->plan_id;
        $subscription->start_date = $request->start_date;
        $subscription->expired_date = $request->expired_date;
        $subscription->save();

        Toastr::success('"The merchant is subscribed"' . $merchant->name . '" With the package "' . $plan->name . '" Successfully', 'Successfully');
        return redirect()->route('merchant.index');

    } catch (\Exception $e) {
        \Log::error('Merchant Subscription Error', [
            'merchant_id' => $merchant_id,
            'plan_id' => $request->plan_id,
            'user_id' => auth()->id(),
            'user_type' => auth()->user()->user_type,
            'error' => $e->getMessage(),
        ]);
        Toastr::error('The merchant failed to subscribe to the package: ' . $e->getMessage(), 'error');
        return redirect()->back();
    }
}
}
