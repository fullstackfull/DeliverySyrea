<?php

namespace App\Http\Resources\DeveloperSeries;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        $imageUrl = null;
    if ($this->image) {
        $imageUrl = filter_var($this->image, FILTER_VALIDATE_URL) 
                    ? $this->image 
                    : asset('storage/' . $this->image);
    }
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'image' => $imageUrl,
            'user_type' => $this->user_type,
            'fcm_token' => $this->fcm_token,
            'last_login_at' => $this->last_login_at,
            'address'=>$this->address,
            'created_at' => $this->created_at,
            'company' => $this->whenLoaded('company', function () {
                return [
                    'id' => $this->company->id ?? null,
                    'name' => $this->company->name ?? null,
                ];
            }),
        ];
    }
}