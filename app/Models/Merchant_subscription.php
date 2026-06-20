<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchant_subscription extends Model
{
   protected $fillable = [
        'user_id',
        'merchant_plan_id',
        'start_date',
        'expired_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expired_date' => 'date',
    ];

    /**
     * Relationship: المستخدم (التاجر)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relationship: الخطة
     */
    public function plan()
    {
        return $this->belongsTo(MerchantPlan::class, 'merchant_plan_id', 'id');
    }

    /**
     * Scope: الاشتراكات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('expired_date', '>=', now()->toDateString());
    }

    /**
     * Check: هل الاشتراك ساري المفعول؟
     */
    public function isValid()
    {
        return $this->expired_date >= now()->toDateString();
    }

    /**
     * Accessor: عرض الحالة بشكل HTML
     */
    public function getMyStatusAttribute()
    {
        if ($this->isValid()) {
            return '<span class="badge badge-pill badge-success">Active</span>';
        } else {
            return '<span class="badge badge-pill badge-danger">Expired</span>';
        }
    }
}
