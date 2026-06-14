<?php

namespace App\Http\Controllers\Api\V10;

use App\Enums\ParcelStatus;
use App\Enums\StatementType;
use App\Http\Controllers\Controller;
use App\Http\Resources\v10\DeliverymanUserResource;
use App\Http\Resources\v10\ParcelResource;
use App\Http\Resources\v10\UserResource;
use App\Models\Backend\DeliveryMan;
use App\Models\Backend\ParcelEvent;
use App\Models\User;
use App\Repositories\DeliveryMan\DeliveryManInterface;
use App\Repositories\Parcel\ParcelInterface;
use App\Traits\ApiReturnFormatTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliverymanController extends Controller
{
    use ApiReturnFormatTrait;

    protected $parcel;
    protected $deliveryman;
    public function __construct(ParcelInterface $parcel,DeliveryManInterface $deliveryman){
        $this->parcel  = $parcel;
        $this->deliveryman = $deliveryman;
    }

    //dashboard
    public function dashboard(){
        try {

            $data         = [];
            $data['deliveryman_assign']      = ParcelResource::collection($this->parcel->deliverymanStatusParcel(ParcelStatus::DELIVERY_MAN_ASSIGN));
            $data['deliveryman_re_schedule'] = ParcelResource::collection($this->parcel->deliverymanStatusParcel(ParcelStatus::DELIVERY_RE_SCHEDULE));
            $data['return_to_courier']       = ParcelResource::collection($this->parcel->deliverymanStatusParcel(ParcelStatus::RETURN_TO_COURIER));
            $data['delivered']               = ParcelResource::collection($this->parcel->deliverymanStatusParcel(ParcelStatus::DELIVERED));

            return $this->responseWithSuccess(__('dashboard.delivery_man'),$data,200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    //profile
    public function profile(){
        try {

            $data                         = [];
            $data['user']                 = new  DeliverymanUserResource(Auth::user());
            $data['current_balance']      = $data['user']->deliveryman->current_balance;
            $data['deliveryman_earn']     = $this->deliveryman->deliverymanEarn(StatementType::INCOME)->sum('amount');
            $data['total_cod']            = number_format($this->deliveryman->totalCOD(StatementType::EXPENSE)->sum('amount') - $this->deliveryman->totalCOD(StatementType::INCOME)->sum('amount'),2) ;
            $data['delivery_in_progress'] = $this->parcel->deliverymanStatusParcel(ParcelStatus::DELIVERY_MAN_ASSIGN)->count();
            $data['completed_delivered']  = $this->parcel->deliverymanStatusParcel(ParcelStatus::DELIVERED)->count();
            $data['canceled_delivered']   = $this->deliveryman->totalCOD(StatementType::INCOME)->groupBy('parcel_id')->count();

            return $this->responseWithSuccess(__('dashboard.delivery_man'),$data,200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

/*
    public function paymentLogs(){
        try {

            $data = [];
            $data['income'] = $this->deliveryman->paymentLogs()['income'];
            $data['expense'] = $this->deliveryman->paymentLogs()['expense'];
            return $this->responseWithSuccess(__('dashboard.delivery_man'),$data,200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }*/
        //new code
      public function paymentLogs()
    {
    try {
        $userId = Auth::id();
        $codWallet = \App\Models\MyWallet::where('user_id', $userId)
            ->where('type', 'cod_float')
            ->first();

        $codBalance = $codWallet ? (float) $codWallet->balance : 0.00;
        $codTransactions = [];

        if ($codWallet) {
            $codTransactions = \App\Models\WalletTransaction::where('my_wallet_id', $codWallet->id)
                ->latest()
                ->get()
                ->map(function ($transaction) {
                    $parcelDetails = null;
                    try {
                        if ($transaction->reference_type && class_exists($transaction->reference_type)) {
                            $reference = $transaction->reference;
                            if ($reference) {
                                $parcelDetails = [
                                    'parcel_id' => $reference->id,
                                    'tracking_id' => $reference->tracking_id ?? 'غير متوفر',
                                    'customer_name' => $reference->customer_name ?? 'غير متوفر',
                                ];
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::warning("Could not load reference for transaction {$transaction->id}: " . $e->getMessage());
                    }

                    return [
                        'id' => $transaction->id,
                        'amount' => (float) $transaction->amount,
                        'operation_type' => $transaction->operation_type,
                        'category' => $transaction->category,
                        'description' => $transaction->description,
                        'balance_after' => (float) $transaction->balance_after,
                        'date' => $transaction->created_at->format('Y-m-d H:i:s'),
                        'parcel_details' => $parcelDetails
                    ];
                });
        }

        $returnWallet = \App\Models\MyWallet::where('user_id', $userId)
            ->where('type', 'return')
            ->first();

        $returnBalance = $returnWallet ? (float) $returnWallet->balance : 0.00;
        $returnTransactions = [];

        if ($returnWallet) {
            $returnTransactions = \App\Models\WalletTransaction::where('my_wallet_id', $returnWallet->id)
                ->latest()
                ->get()
                ->map(function ($transaction) {
                    $parcelDetails = null;
                    try {
                        if ($transaction->reference_type && class_exists($transaction->reference_type)) {
                            $reference = $transaction->reference;
                            if ($reference) {
                                $parcelDetails = [
                                    'parcel_id' => $reference->id,
                                    'tracking_id' => $reference->tracking_id ?? 'غير متوفر',
                                ];
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::warning("Could not load reference for transaction {$transaction->id}: " . $e->getMessage());
                    }

                    return [
                        'id' => $transaction->id,
                        'amount' => (float) $transaction->amount,
                        'operation_type' => $transaction->operation_type,
                        'category' => $transaction->category,
                        'description' => $transaction->description,
                        'balance_after' => (float) $transaction->balance_after,
                        'date' => $transaction->created_at->format('Y-m-d H:i:s'),
                        'parcel_details' => $parcelDetails
                    ];
                });
        }
        $data = [
            'expense' => [
                'current_balance' => $codBalance,
                'transactions' => $codTransactions
            ],
            'income' => [
                'current_balance' => $returnBalance,
                'transactions' => $returnTransactions
            ]
        ];

        return $this->responseWithSuccess(__('dashboard.delivery_man'), $data, 200);

    } catch (\Throwable $th) {
        \Log::error('Payment Logs Error: ' . $th->getMessage());
        return $this->responseWithError(__('parcel.error_msg'), [], 500);
    }
}

///////////////////////////////////////////
    public function parcelPaymentLogs(){
        try {

            $data = [];
            $data['parcel_payment_logs'] = $this->deliveryman->parcelPaymentLogs();
            return $this->responseWithSuccess(__('dashboard.delivery_man'),$data,200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    public function parcelStatus(){
        try {
            $data    = [];
            $data [] = trans('ApiParcelStatus');

            return $this->responseWithSuccess(__('parcel.status'),$data,200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }

    public function parcelLocationUpdate(Request $request){
        try {

            $user = User::find($request->deliveryID)->deliveryman->id;
            $parcelEvents = ParcelEvent::where('delivery_man_id',$user)->get();
            if(!blank($parcelEvents)) {
                foreach ($parcelEvents as $parcelEvent) {
                    $parcelEvent->delivery_lat = $request->lat;
                    $parcelEvent->delivery_long = $request->long;
                    $parcelEvent->save();
                }
            }

            return $this->responseWithSuccess(__('parcel.status'),[],200);
        } catch (\Throwable $th) {
            return $this->responseWithError(__('parcel.error_msg'), [],500);
        }
    }
    public function parcelStatusUpdate(Request $request){
    $parcel = \App\Models\Backend\Parcel::find($request->parcel_id);
    if ($parcel && $parcel->status == ParcelStatus::DELIVERED) {
        return $this->responseWithError('The parcel has been received and its status cannot be changed.', [], 400);
    }

        switch ($request->status_action) {
            //return to qourier
            case ParcelStatus::RETURN_TO_COURIER:
                if($this->parcel->returntoQourier($request->parcel_id, $request)):
                    return $this->responseWithSuccess(__('parcel.return_to_qourier_success'),['test'],200);
                else:
                    return $this->responseWithError(__('parcel.error_msg'), [],500);
                endif;
                break;

            //partial delivered
            case ParcelStatus::PARTIAL_DELIVERED:
                if($this->parcel->parcelPartialDelivered($request->parcel_id, $request)):
                    return $this->responseWithSuccess(__('parcel.partial_delivered_success'),['yy'],200);
                else:
                    return $this->responseWithError(__('parcel.error_msg'), [],500);
                endif;
                break;

        case ParcelStatus::DELIVERED:
   
            if($this->parcel->parcelDelivered($request->parcel_id, $request)):
                //new code
         $parcel = \App\Models\Backend\Parcel::find($request->parcel_id);
                if ($parcel->cod_amount2 > 0) {
            $this->recordCodTransaction($parcel, 'Full collection ');
        }
        ///////////////////
        return $this->responseWithSuccess(__('parcel.delivered_success'),['yyyyy'],200);
        else:
        return $this->responseWithError(__('parcel.error_msg'), [],500);
      endif;
      break;
    }
    }
    //new code
private function recordCodTransaction($parcel, string $descriptionPrefix)
{
    if ($parcel->cod_amount2 > 0) {
        
        $alreadyRecorded = \App\Models\WalletTransaction::where('reference_type', get_class($parcel))
            ->where('reference_id', $parcel->id)
            ->where('category', 'cod_collected')
            ->exists();

        if (!$alreadyRecorded) {
            try {
                $walletService = app(\App\Http\Services\WalletService::class);
                
                $userId = Auth::id();
                
                if (!$userId) {
                    throw new \Exception('The user ID was not found.');
                }
                
                $walletService->recordCodCollection(
                    userId: $userId,
                    amount: $parcel->cod_amount2,
                    referenceModel: $parcel,
                    description: "{$descriptionPrefix}  Parcel No {$parcel->id}"
                );
                
                \Log::info(" Successfully recorded COD collection for parcel {$parcel->id}, user_id: {$userId}");
                
            } catch (\Exception $e) {
                \Log::error(" Failed to record COD collection for parcel {$parcel->id}: " . $e->getMessage());
                \Log::error("Stack trace: " . $e->getTraceAsString());
            }
        }
    }
}
}
