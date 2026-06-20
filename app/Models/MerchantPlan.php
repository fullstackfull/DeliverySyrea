<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Status;
class MerchantPlan extends Model
{
    protected $fillable = [
        'name',
        'parcel_count',
        'deliveryman_count',
        'days_count',
        'price',
        'description',
        'status',
    ];
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Scope: جلب الخطط النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('status', Status::ACTIVE);
    }

    /**
     * Accessor: عرض الحالة بشكل HTML
     */
    public function getMyStatusAttribute()
    {
        if ($this->status == Status::ACTIVE) {
            return '<span class="badge badge-pill badge-success">' . trans("status." . $this->status) . '</span>';
        } else {
            return '<span class="badge badge-pill badge-danger">' . trans("status." . $this->status) . '</span>';
        }
    }

    /**
     * Accessor: تحويل الأيام إلى اسم مقروء
     */
    public function getIntvalNameAttribute()
    {
        $days = $this->days_count;
        $name = $days . ' Days';

        if ($days >= 365) {
            $year = $days / 365;
            $name = (int)$year . ' Years';
        } elseif ($days >= 30) {
            $month = $days / 30;
            $name = (int)$month . ' Month';
        }

        return $name;
    }

    /**
     * Relationship: الاشتراكات المرتبطة بهذه الخطة
     */
    public function subscriptions()
    {
        return $this->hasMany(MerchantSubscription::class, 'merchant_plan_id', 'id');
    }
}
