<?php

namespace App\Http\Resources\DeveloperSeries;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParcelLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $company = \App\Models\User::where('company_id', $this->company_id)
            ->whereNotNull('company_type')
            ->select('company_type', 'name')
            ->first();

        return [
            'id'              => $this->id,
            'company_id'      => $this->company_id,
            'company_name'    => $company->name ?? null,
            'company_type'    => $company->company_type ?? null,
            'delivery_charge' => $this->delivery_charge,
            'cod_amount2'     => $this->is_amount_collected ? null : $this->cod_amount2,
            'is_amount_collected' => (bool) $this->is_amount_collected,
        ];
    }
}
