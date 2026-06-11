<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class WalletChargeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->user_type == 6;
    }

    public function rules(): array
    {
        return [
            'merchant_id'      => ['required', 'integer', 'exists:merchants,id'],
            'amount'           => ['required', 'numeric', 'min:0.01'],
            'transaction_type' => ['required', 'in:credit,debit'],
            'note'             => ['nullable', 'string', 'max:500'],
        ];
    }
}