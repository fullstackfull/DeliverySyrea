<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parcel_status extends Model
{
     protected $fillable = [
        'order_id',
        'parcel_created',
        'status',
        'platform',
        'required_amount'
    ];

    protected $casts = [
        'parcel_created' => 'integer',
    ];


    public function parcel()
    {
        // نفترض أن invoice_no في جدول parcels يحتوي على رقم طلب WooCommerce (order_id)
        // إذا كان لديك عمود آخر، استبدل 'invoice_no' باسمه
        return $this->hasOne(Parcel::class, 'invoice_no', 'order_id');
    }
}
