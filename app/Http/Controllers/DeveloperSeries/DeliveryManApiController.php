<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\DeliveryMan\DeliveryManInterface;
use App\Http\Requests\DeliveryMan\DeliveryManRequest;
use App\Models\Backend\DeliveryMan;
class DeliveryManApiController extends Controller
{
    protected $repo;

    public function __construct(DeliveryManInterface $repo)
    {
        $this->repo = $repo;
    }
    public function index(Request $request)
    {
        $deliveryMans = $this->repo->all();
        
        return response()->json([
            'success' => true,
            'data'    => $deliveryMans
        ]);
    }

    public function filter(Request $request)
    {
        $deliveryMans = $this->repo->filter($request);
        
        return response()->json([
            'success' => true,
            'data'    => $deliveryMans
        ]);
    }

   public function store(DeliveryManRequest $request)
    {
        $this->prepareNumericFields($request);
            $deliveryman_count = DeliveryMan::companywise()->count();
        
        if (!settings()->subscription) {
            return response()->json([
                'success' => false,
                'message' => 'Subscription not found or something went wrong!'
            ], 403);
        } elseif (settings()->subscription && settings()->subscription->deliveryman_count <= $deliveryman_count) {
            return response()->json([
                'success' => false,
                'message' => 'You have limited deliveryman manage. Please upgrade your package.'
            ], 403);
        }
        if ($this->repo->store($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Delivery man added successfully'
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add delivery man'
            ], 500);
        }
    }

    public function show($id)
    {
        $deliveryman = $this->repo->get($id);
        
        if (!$deliveryman) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

        $deliveryman->load('user');
        return response()->json([
            'success' => true,
            'data'    => [
                'deliveryman' => $deliveryman,
            ]
        ]);
    }

    public function update(DeliveryManRequest $request, $id)
    {
        $request->merge(['id' => $id]);

        if ($this->repo->update($id, $request)) {
            return response()->json([
                'success' => true,
                'message' => __('deliveryman.update_msg')
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('deliveryman.error_msg')
            ], 500);
        }
    }

    
    public function destroy($id)
    {
        $result = $this->repo->delete($id);
        
        if ($result) {
            return response()->json([
                'success' => true,
                'message' => __('deliveryman.delete_msg')
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized or not found'
        ], 403);
    }
     private function prepareNumericFields(Request $request)
    {
        $numericFields = ['salary', 'delivery_charge', 'pickup_charge', 'return_charge', 'opening_balance'];
        foreach ($numericFields as $field) {
            if (is_null($request->input($field))) {
                $request->merge([$field => '']);
            }
        }
    }
}
