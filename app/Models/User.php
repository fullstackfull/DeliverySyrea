<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Models\Backend\Upload;
use App\Models\Backend\Hub;
use App\Models\Backend\Department;
use App\Models\Backend\Designation;
use App\Enums\Status;
use App\Models\Backend\Account;
use App\Models\Backend\DeliveryMan;
use App\Models\Backend\GeneralSettings;
use App\Models\Backend\Merchant;
use App\Models\Backend\Role;
use App\Models\Backend\Salary;
use App\Models\Backend\Subscription;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'hub_id',
        'image_id',
        'facebook_id',
        'google_id',
        'user_type',
        'company_type',
        'company_delivery_id',
        'delivery_rate_per_km',
        'rate_per_kg',
        'delivery_worker_percentage',
        'device_token',
                'token_expires_at',
                 'temporary_login_token',
        
        'company_percentage'
    ];


    /**
     * Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->useLogName('User')
        ->logOnly(['name', 'email'])
        ->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'    => 'datetime',
        'permissions'          => 'array', 
    ];

    // Get single row in Hub table.
    public function hub()
    {
        return $this->belongsTo(Hub::class, 'hub_id', 'id');
    }

    // Get single row in Upload table.
    public function upload()
    {
        return $this->belongsTo(Upload::class, 'image_id', 'id');
    }

    // Get single row in Department table.
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    // Get single row in Designation table.
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }

    // Get all row. Descending order using scope.
    public function scopeOrderByDesc($query, $data)
    {
        $query->orderBy($data, 'desc');
    }

    public function getImageAttribute()
    {
        if (!empty($this->upload->original['original']) && file_exists(public_path($this->upload->original['original']))) {
            return static_asset($this->upload->original['original']);
        }
        return static_asset('images/default/user.png');
    }

    public function getMyStatusAttribute()
    {
        if($this->status == Status::ACTIVE){
            $status = '<span class="badge badge-pill badge-success">'.trans("status." . $this->status).'</span>';
        }else {
            $status = '<span class="badge badge-pill badge-danger">'.trans("status." . $this->status).'</span>';
        }
        return $status;
    }

    public function merchant(){
        return $this->belongsTo(Merchant::class,'id','user_id');
    }

    public function role(){
        return $this->belongsTo(Role::class,'role_id','id');
    }

    public function deliveryman(){
        return $this->belongsTo(DeliveryMan::class,'id','user_id');
    }

    public function salary()
    {
        return $this->hasMany(Salary::class,'user_id','id');
    }

    public function accounts(){
        return $this->hasMany(Account::class,'user_id','id');
    }

    public function company(){
        return $this->belongsTo(GeneralSettings::class,'company_id','id');
    }

    public function getSubscriptionAttribute(){
        return Subscription::where('company_id',$this->company_id)->orderBy('id','desc')->first();
    }
    
    public function scopeCompanywise($query){
        return $query->where('company_id',settings()->id);
    }

    public function tenantDetails(){
        return $this->belongsTo(Tenant::class,'company_id','company_id')->with('domains');
    }

    public function wallets()
    {
     return $this->hasMany(MyWallet::class);
    }


    public function walletTransactions()
    {
      return $this->hasMany(WalletTransaction::class);
    }


   public function rechargeWallet()
   {
     return $this->hasOne(MyWallet::class)->where('type', 'recharge');
    }

   public function returnWallet()
   {
     return $this->hasOne(MyWallet::class)->where('type', 'return');
    }
   public function codFloatWallet()
   {
     return $this->hasOne(MyWallet::class)->where('type', 'cod_float');
    }
    public function getRechargeBalance(): float
    {
     $wallet = $this->rechargeWallet()->first();
     return $wallet ? (float) $wallet->balance : 0.00;
    }
    public function getReturnBalance(): float
    {
     $wallet = $this->returnWallet()->first();
     return $wallet ? (float) $wallet->balance : 0.00;
    }

     public function getTotalBalance(): float
    {
      return $this->getRechargeBalance() + $this->getReturnBalance();
    }
    // أضف هذه الدوال في Model User

public function profitsWallet()
{
    return $this->hasOne(MyWallet::class)->where('type', 'profits');
}

public function costsWallet()
{
    return $this->hasOne(MyWallet::class)->where('type', 'costs');
}

public function getProfitsBalance(): float
{
    $wallet = $this->profitsWallet()->first();
    return $wallet ? (float) $wallet->balance : 0.00;
}

public function getCostsBalance(): float
{
    $wallet = $this->costsWallet()->first();
    return $wallet ? (float) $wallet->balance : 0.00;
}
public function pickupCenters()
{
    return $this->hasMany(PickupCenter::class, 'user_id');
}

/**
 * المراكز التي يديرها المستخدم (عبر manager_id)
 */
public function managedPickupCenters()
{
    return $this->hasMany(PickupCenter::class, 'manager_id');
}

/**
 * المراكز النشطة فقط
 */
public function activePickupCenters()
{
    return $this->hasMany(PickupCenter::class, 'user_id')->where('status', 1);
}

/**
 * الحصول على عدد المراكز
 */
public function getPickupCentersCountAttribute(): int
{
    return $this->pickupCenters()->count();
}


public function getActivePickupCentersCountAttribute(): int
{
    return $this->activePickupCenters()->count();
}


public function isPickupCenterManager(): bool
{
    return $this->managedPickupCenters()->exists();
}


public function getCurrentManagedCenters()
{
    return $this->managedPickupCenters()->where('status', 1)->get();
}
public function secrets()
   {
       return $this->hasMany(UserSecret::class);
   }
}
