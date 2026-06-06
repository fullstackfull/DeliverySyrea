<?php

namespace App\Http\Resources\DeveloperSeries;

use Illuminate\Http\Resources\Json\JsonResource;

class MerchantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'merchant_unique_id' => $this->merchant_unique_id,
            'business_name' => $this->business_name,
            'name' => $this->user?->name,
            'email' => $this->user?->email,
            'mobile' => $this->user?->mobile,
            'address' => $this->user?->address ?? $this->address,
            'status' => $this->user?->status,
            'status_text' => $this->user?->status == 1 ? 'نشط' : 'معطل',
            'hub_id' => $this->user?->hub_id,
            'wallet_balance' => $this->wallet_balance ?? 0, 
            'hub_name' => $this->whenLoaded('user', function () {
                return $this->user?->hub?->name;
            }),
            
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}