<?php

namespace App\Http\Requests\Merchant;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'                  => ['required','string','max:191'],
            'business_name'         => ['required','string'],
            'mobile'                => ['required','numeric','digits_between:11,14'], 
            'hub'                   => ['required','numeric'],
            'status'                => ['required','numeric'],
            'password'              => ['required','min:6'],
            'address'               => ['required','string','max:191'],
            'payment_period'        => ['numeric'],
            'wallet_use_activation' => ['nullable', 'boolean'],
        ];
    }



    public function withValidator($validator)
    {

        $validator->after(function ($validator) { 
                if ($this->userUniqueCheck()) {
                    $validator->errors()->add('email',  'The email or phone has already been taken.');
                }
        });
    }

private function userUniqueCheck()
{ 
    // new code
    // إذا كان المستخدم رقم 6، نستخدم 3، وإلا نستخدم الإعدادات العامة
    $companyId = (auth()->check() && auth()->user()->user_type == 6) ? 3 : settings()->id;

    $data = [];
    $data['email']  = $this->email;
    $data['mobile'] = $this->mobile;

    // الفحص باستخدام الـ companyId المتغير
    $user = User::where('company_id', $companyId)->where(function($query) use ($data) {
        if (!empty($data['email'])) {
            $query->where('email', $data['email']);
        }
        if (!empty($data['mobile'])) {
            $query->orWhere('mobile', $data['mobile']);
        }
    })->first();

    if (blank($user)) {
        return false;
    }
    return true;
}



}
