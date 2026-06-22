<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Enums\UserType;
use App\Repositories\Profile\ProfileInterface;
use App\Http\Resources\DeveloperSeries\LoginResource;
use App\Http\Resources\DeveloperSeries\UserResource;
use App\Http\Requests\Profile\UpdateRequest;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Models\Backend\Parcel;
use App\Models\Backend\Merchant;
use App\Models\Backend\Hub;
use App\Models\Backend\Deliveryman;
use App\Models\Backend\MerchantShops;
use App\Enums\ParcelStatus;
use Carbon\Carbon;

class company extends Controller
{
    protected $repo;
    
    public function __construct(ProfileInterface $repo)
    {
        $this->repo = $repo;
    }
    public function login(Request $request)
    {
    
    $request->validate([
        'email' => 'required|string',
        'password' => 'required|string',
        'device_token' => 'nullable|string', 
    ]);

    
    $user = User::where(function($query) use ($request) {
        $query->where('email', $request->email)
              ->orWhere('mobile', $request->email);
    })->first();

    
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'The entered data is incorrect.',
            'errors' => ['credentials' => ['The provided credentials are incorrect.']]
        ], 401);
    }

    if (tenant()) {
        if ($user->user_type == UserType::ADMIN) {
            return response()->json([
                'success' => false,
                'message' => 'This type of account is not allowed to access this site.'
            ], 403);
        }
        if ($user->company_id != settings()->id) {
            return response()->json([
                'success' => false,
                'message' => 'This account is not affiliated with this company.'
            ], 403);
        }
    } else {
        if ($user->user_type != UserType::ADMIN) {
            return response()->json([
                'success' => true,
                'message' => 'Successful login, please use the company domain',
                'data' => [
                    'tenant_domain' => $user->tenantDetails->domains[0]->domain ?? null,
                    'user_type' => $user->user_type
                ]
            ], 200);
        }
    }

    if (method_exists($this, 'hasTooManyLoginAttempts') &&
        $this->hasTooManyLoginAttempts($request)) {
        
        $seconds = $this->limiter()->availableIn(
            $this->throttleKey($request)
        );
        
        return response()->json([
            'success' => false,
            'message' => 'The number of login attempts has been exceeded, please try again'. $seconds .'second',
            'retry_after' => $seconds
        ], 429);
    }

    $token = $user->createToken($request->device_name ?? 'mobile-app')->plainTextToken;

     if ($request->filled('device_token')) {
          $user->update([
            'fcm_token' => $request->device_token,
            'last_login_at' => now()
          ]);
        }
   
      $user->loadMissing('company');
      return (new LoginResource(
       $user, 
       $token, 
       null, 
       $tenantDomain ?? null
       ))->response()->setStatusCode(200);
    }

    public function logout(Request $request)
    {
    try {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على جلسة صالحة'
            ], 401);
        }

        $user->currentAccessToken()->delete();
        $user->update([
            'fcm_token' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الخروج بنجاح'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء تسجيل الخروج',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
    }

    public function me(Request $request)
    {
        try {
            $user = $this->repo->get($request->user()->id);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم العثور على بيانات المستخدم'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم جلب البيانات بنجاح',
                'data' => new UserResource($user)
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب البيانات',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function update(UpdateRequest $request)
    {
        try {
            $user = $request->user();
            $data = $request->validated(); 
            if ($request->hasFile('image')) {
                if ($user->image && !filter_var($user->image, FILTER_VALIDATE_URL)) {
                    Storage::disk('public')->delete($user->image);
                }
                $imagePath = $request->file('image')->store('image', 'public');
                $data['image'] = $imagePath;
            }

            $request->merge($data);

            $result = $this->repo->update($user->id, $request);
            
            if ($result) {
                $updatedUser = $this->repo->get($user->id);
                
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث الملف الشخصي بنجاح',
                    'data' => new UserResource($updatedUser)
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء تحديث البيانات'
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحديث الملف الشخصي',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

 public function updatePassword(UpdatePasswordRequest $request)
    {
        try {
            $userId = $request->user()->id;
            
            $result = $this->repo->updatePassword($userId, $request);
            
            if ($result == 1) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث كلمة المرور بنجاح'
                ], 200);
            } elseif ($result == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'كلمة المرور القديمة غير صحيحة',
                    'errors' => ['old_password' => ['كلمة المرور القديمة غير صحيحة']]
                ], 422);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء تحديث كلمة المرور'
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تحديث كلمة المرور',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
        public function refreshToken(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized, please login first'
                ], 401);
            }
            $currentToken = $user->currentAccessToken();
            $deviceName = $currentToken ? $currentToken->name : ($request->input('device_name') ?? 'mobile-app');
            if ($currentToken) {
                $currentToken->delete();
            }
            $newToken = $user->createToken($deviceName)->plainTextToken;
            if ($request->filled('device_token')) {
                $user->update([
                    'fcm_token' => $request->device_token
                ]);
            }

            $user->update([
                'last_login_at' => now()
            ]);
            $user->loadMissing(['company', 'tenantDetails.domains']);
            $tenantDomain = null;
            if ($user->tenantDetails && isset($user->tenantDetails->domains[0])) {
                $tenantDomain = $user->tenantDetails->domains[0]->domain;
            }
            return (new LoginResource(
                $user, 
                $newToken, 
                null, 
                $tenantDomain
            ))->response()->setStatusCode(200);

          } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while refreshing the token',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
       public function DashboardCompany(Request $request)
{
    try {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in first'
            ], 401);
        }

        if (!$user->company_id) {
            return response()->json([
                'success' => false,
                'message' => 'No company is associated with this account.'
            ], 404);
        }

        $companyId = $user->company_id;
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $totalParcels = Parcel::where('company_id', $companyId)->count();
        
        $todayParcels = Parcel::where('company_id', $companyId)
            ->whereDate('created_at', $today)
            ->count();
        
        $thisMonthParcels = Parcel::where('company_id', $companyId)
            ->where('created_at', '>=', $thisMonth)
            ->count();

        $totalMerchants = Parcel::where('company_id', $companyId)
            ->distinct('merchant_id')
            ->count('merchant_id');

        $totalHubs = Hub::where('company_id', $companyId)->count();
        $totalDeliveryMen = Deliveryman::where('company_id', $companyId)->count();
        $pendingParcels = Parcel::where('company_id', $companyId)
            ->where('status', ParcelStatus::PENDING)
            ->count();
        
        $deliveredParcels = Parcel::where('company_id', $companyId)
            ->whereIn('status', [
                ParcelStatus::DELIVERED,
                ParcelStatus::DELIVER,
                ParcelStatus::PARTIAL_DELIVERED
            ])
            ->count();
        
        $returnedParcels = Parcel::where('company_id', $companyId)
            ->whereIn('status', [
                ParcelStatus::RETURNED_MERCHANT,
                ParcelStatus::RETURN_RECEIVED_BY_MERCHANT,
                ParcelStatus::RETURN_WAREHOUSE
            ])
            ->count();
        
        $inTransitParcels = Parcel::where('company_id', $companyId)
            ->whereIn('status', [
                ParcelStatus::PICKUP_ASSIGN,
                ParcelStatus::RECEIVED_WAREHOUSE,
                ParcelStatus::DELIVERY_MAN_ASSIGN,
                ParcelStatus::TRANSFER_TO_HUB,
                ParcelStatus::RECEIVED_BY_HUB
            ])
            ->count();

        $totalCashCollection = Parcel::where('company_id', $companyId)
            ->where('is_amount_collected', true)
            ->sum('cash_collection');
        
        $totalDeliveryCharges = Parcel::where('company_id', $companyId)
            ->sum('delivery_charge');

        return response()->json([
            'success' => true,
            'message' => 'Control panel data was retrieved ',
            'data' => [
                'parcels' => [
                    'total' => $totalParcels,
                    'today' => $todayParcels,
                    'this_month' => $thisMonthParcels,
                    'pending' => $pendingParcels,
                    'delivered' => $deliveredParcels,
                    'returned' => $returnedParcels,
                    'in_transit' => $inTransitParcels
                ],
                'merchants' => [
                    'total' => $totalMerchants
                ],
                
                'hubs' => [
                    'total' => $totalHubs
                ],
                'delivery_men' => [
                    'total' => $totalDeliveryMen
                ],
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while retrieving control panel data.',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}
}
