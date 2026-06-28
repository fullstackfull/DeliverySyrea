<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PickupCenter extends Model
{  
   use HasFactory;
   protected $fillable = [
        'user_id',
        'name',
        'address',
        'lat',
        'long',
        'description',
        'status',
    ];

    protected $casts = [
        'lat' => 'decimal:7',
        'long' => 'decimal:7',
        'status' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // ✅ تعديل الـ scope
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
