<?php

namespace App\Http\Resources\DeveloperSeries;

use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    public $token;
    public $message;
    public $tenantDomain;

    
    public function __construct($user, $token = null, $message = null, $tenantDomain = null)
    {
        parent::__construct($user);
        $this->token = $token;
        $this->message = $message;
        $this->tenantDomain = $tenantDomain;
    }

    public function toArray($request)
    {
        return [
            'success' => true,
            'message' => $this->message ?? 'تم تسجيل الدخول بنجاح',
            'data' => [
                'user' => [
                    'id'        => $this->id,
                    'name'      => $this->name,
                    'email'     => $this->email,
                    'mobile'    => $this->mobile,
                    'user_type' => $this->user_type,
                    'avatar'    => $this->avatar ?? null,
                    'company'   => $this->company->name ?? null, // تأكد من تحميل العلاقة إذا لزم
                ],
                'token'      => $this->token,
                'token_type' => 'Bearer',
                'expires_at' => now()->addDays(30)->toDateTimeString(),
                'tenant_domain' => $this->when(!empty($this->tenantDomain), $this->tenantDomain),
            ]
        ];
    }
}