<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Hub\StoreHubRequest;
use App\Http\Requests\Hub\UpdateHubRequest;
use App\Models\Backend\Hub;
use App\Models\Backend\Parcel;
use App\Repositories\Hub\HubInterface;
use App\Enums\ParcelStatus;
use App\Enums\Status;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http; 
class HubApiController extends Controller
{
    protected $repo;

    public function __construct(HubInterface $repo)
    {
        $this->repo = $repo;
    }
    public function index(Request $request)
    {
        $hubs = $this->repo->all(); 
        
        return response()->json([
            'success' => true,
            'message' => 'تم جلب قائمة المراكز بنجاح',
            'data' => $hubs
        ]);
    }

    public function store(StoreHubRequest $request)
    {
     try {
        $validated = $request->validated();
        $user = $request->user();
                \Log::info('User Data:', ['user_id' => $user->id, 'company_id_from_user' => $user->company_id ?? 'NULL']);
        $validated['company_id'] = $user->company_id ?? settings()->id;
        
        \Log::info('Final Data to be saved:', $validated);
        
        $hub = Hub::create($validated);
        
        if ($hub) {
            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المركز بنجاح',
                'data' => $hub
            ], 201);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'فشل في حفظ المركز',
            'debug_info' => $validated
        ], 422);

     } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'success' => false,
            'message' => 'خطأ في قاعدة البيانات',
            'error_details' => config('app.debug') ? $e->getMessage() : null
        ], 500);
     } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء إضافة المركز',
            'error_details' => config('app.debug') ? $e->getMessage() : null
        ], 500);
      }
    }
   
    public function update(UpdateHubRequest $request, $id)
    {
        $request->merge(['id' => $id]);
        
        if ($this->repo->update($id, $request)) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث بيانات المركز بنجاح',
                'data' => $this->repo->get($id)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء تحديث المركز'
        ], 500);
    }

   
    public function destroy($id)
    {
        $this->repo->delete($id);
        
        return response()->json([
            'success' => true,
            'message' => 'تم حذف المركز بنجاح'
        ]);
    }

   
    public function view(Request $request, $id)
    {
        $hub = $this->repo->get($id);
        if (!$hub) {
            return response()->json(['success' => false, 'message' => 'المركز غير موجود'], 404);
        }

        $t_parcels = $this->repo->parcelFilter($request, $id)->get();
        
        // حساب الإحصائيات
        $stats = [
            'total_parcels' => $t_parcels->count(),
            'total_cash_collection' => $t_parcels->sum('cash_collection'),
            'total_delivered_cash' => $t_parcels->where('status', ParcelStatus::DELIVERED)->sum('cash_collection'),
            'total_partial_cash' => $t_parcels->where('status', ParcelStatus::PARTIAL_DELIVERED)->sum('cash_collection'),
            'total_in_transit_cash' => $t_parcels->whereNotIn('status', [ParcelStatus::DELIVERED, ParcelStatus::PARTIAL_DELIVERED])->sum('cash_collection'),
            'total_delivery_charges' => $t_parcels->sum('delivery_charge'),
            'total_vat_amount' => $t_parcels->sum('vat_amount'),
        ];

        // تجميع الطرود حسب الحالة
        $parcels_grouped = $t_parcels->groupBy('status')->map(function ($items) {
            return $items->count();
        });

        return response()->json([
            'success' => true,
            'message' => 'تم جلب تفاصيل المركز بنجاح',
            'data' => [
                'hub_info' => $hub,
                'statistics' => $stats,
                'parcels_by_status' => $parcels_grouped
            ]
        ]);
    }


 public function mapData()
{
    try {
        $hubs = Hub::companywise()->where('status', \App\Enums\Status::ACTIVE)->get();
        
        $mapData = $hubs->map(function ($hub) {
            $parcelsCount = Parcel::companywise()->where('hub_id', $hub->id)->count();
            
            $coordinates = $this->getCoordinatesFromAddress($hub->address, $hub->hub_lat, $hub->hub_long);
            
            return [
                'id' => $hub->id,
                'name' => $hub->name,
                'phone' => $hub->phone,
                'address' => $hub->address,
                'lat' => $coordinates['lat'],
                'long' => $coordinates['long'],
                'parcels_count' => $parcelsCount,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $mapData
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء جلب بيانات الخريطة',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}

private function getCoordinatesFromAddress($address, $hubLat, $hubLong)
 {
    if (!empty($hubLat) && !empty($hubLong)) {
        return ['lat' => (float) $hubLat, 'long' => (float) $hubLong];
    }
    
    if (empty($address)) {
        return ['lat' => null, 'long' => null];
    }

    $cacheKey = 'hub_coordinates_' . md5($address);
    
    return Cache::remember($cacheKey, 86400, function () use ($address) {
        // أضف withoutVerifying() هنا لتجاهل خطأ شهادة SSL محلياً
        $response = Http::withoutVerifying() 
            ->withHeaders(['User-Agent' => 'WeCourierApp/1.0'])
            ->get('https://nominatim.openstreetmap.org/search', [
                'q' => $address,
                'format' => 'json',
                'limit' => 1,
            ]);
        
        if ($response->successful()) {
            $results = $response->json();
            if (!empty($results)) {
                return [
                    'lat' => (float) $results[0]['lat'],
                    'long' => (float) $results[0]['lon'],
                ];
            }
        }
        
        return ['lat' => null, 'long' => null];
    });
 }
}

