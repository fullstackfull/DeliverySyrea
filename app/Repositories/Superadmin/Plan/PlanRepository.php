<?php
namespace  App\Repositories\Superadmin\Plan;

use App\Enums\Status;
use App\Models\Backend\Superadmin\Plan;
use App\Repositories\Role\RoleInterface;
use Illuminate\Support\Facades\DB;  
use App\Repositories\Superadmin\Plan\PlanInterface;
use App\Models\MerchantPlan;

class PlanRepository implements PlanInterface{
    protected $planModel,$roleRepo;
    public function __construct(Plan $planModel,RoleInterface $roleRepo){
        $this->planModel = $planModel;
        $this->roleRepo = $roleRepo;
    }
    public function get(){
        return $this->planModel::orderBy('position','asc')->paginate(10);
    }
    public function getActive(){
        return $this->planModel::where('status',Status::ACTIVE)->orderBy('position','asc')->get();
    }
    public function getFind($id){
        return $this->planModel::find($id);
    }
    public function store($request){
        try { 
  
            $plan             = new $this->planModel(); 
            $plan->name       = $request->name;
            $plan->parcel_count = $request->parcel_count;
            $plan->deliveryman_count = $request->deliveryman_count;
            $plan->days_count = $request->days_count;
            $plan->price      = $request->price;
            $plan->description= $request->description; 
            $plan->position   = $request->position;
            $plan->modules    = $request->modules?? [];
            $plan->status     = $request->status;
            $plan->save();

           return true;
        } catch (\Throwable $th) {
 
           return false;
        }
    }
    public function update($id,$request){
        try {
            $plan              = $this->planModel::find($id); 
            $plan->name       = $request->name;
            $plan->parcel_count = $request->parcel_count;
            $plan->deliveryman_count = $request->deliveryman_count;
            $plan->days_count = $request->days_count;
            $plan->price      = $request->price;
            $plan->description= $request->description; 
            $plan->position   = $request->position;
            $plan->modules    = $request->modules?? [];
            $plan->status     = $request->status;
            $plan->save(); 
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
    public function delete($id){
        return $this->planModel::destroy($id);
    }
 
   //new code
   public function get1()
{
    return MerchantPlan::orderBy('id', 'desc')->paginate(10);
}

public function getActive1()
{
    return MerchantPlan::where('status', \App\Enums\Status::ACTIVE)->orderBy('id', 'desc')->get();
}

public function getFind1($id)
{
    return MerchantPlan::find($id);
}

public function store1($request)
{
    try {
        $plan = new MerchantPlan();
        $plan->name = $request->name;
        $plan->parcel_count = $request->parcel_count;
        $plan->deliveryman_count = $request->deliveryman_count;
        $plan->days_count = $request->days_count;
        $plan->price = $request->price;
        $plan->description = $request->description;
        $plan->status = $request->status;
        $plan->save();

        return true;
    } catch (\Throwable $th) {
        \Log::error('Merchant Plan Store Error', ['message' => $th->getMessage()]);
        return false;
    }
}

public function update1($id, $request)
{
    try {
        $plan = MerchantPlan::find($id);
        if (!$plan) {
            return false;
        }
        
        $plan->name = $request->name;
        $plan->parcel_count = $request->parcel_count;
        $plan->deliveryman_count = $request->deliveryman_count;
        $plan->days_count = $request->days_count;
        $plan->price = $request->price;
        $plan->description = $request->description;
        $plan->status = $request->status;
        $plan->save();

        return true;
    } catch (\Throwable $th) {
        \Log::error('Merchant Plan Update Error', ['message' => $th->getMessage()]);
        return false;
    }
}

public function delete1($id)
{
    try {
        return MerchantPlan::destroy($id);
    } catch (\Throwable $th) {
        \Log::error('Merchant Plan Delete Error', ['message' => $th->getMessage()]);
        return false;
    }
}

    

}