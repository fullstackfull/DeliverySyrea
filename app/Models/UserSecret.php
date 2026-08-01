<?php

namespace App\Models;
use App\Enums\SecretType;
use Illuminate\Database\Eloquent\Model;

class UserSecret extends Model
  {
    protected $table = 'user_secret_table';
    protected $fillable = ['user_id', 'secret_type', 'secret'];

    // هذا الكاست (Cast) يقوم بتحويل القيمة من قاعدة البيانات إلى الـ Enum
    protected $casts = [
        'secret_type' => SecretType::class,
        'secret' => 'encrypted', // نصيحة: استخدم التشفير التلقائي للسر
    ];
}

