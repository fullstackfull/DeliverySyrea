<?php

namespace App\Http\Controllers\DeveloperSeries;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Models\PickupCenter; 
class CompanyTransactionController extends Controller
{
   public function index()
    {
        $currentUser = auth()->user();
        $companyOwner = User::where('company_id', $currentUser->company_id)
            ->where('company_owner', 1)
            ->first();

        if (!$companyOwner) {
            return redirect()->back()->with('error', 'Company owner not found.');
        }

        // تحديد نوع الشركة
        $companyType = $companyOwner->company_type;
        
        return view('backend.company_transactions.index', compact('companyOwner', 'companyType'));
    }

    /**
     * عرض نموذج تعديل إعدادات الشركة
     */
    public function edit()
    {
        $currentUser = auth()->user();
        $companyOwner = User::where('company_id', $currentUser->company_id)
            ->where('company_owner', 1)
            ->first();

        if (!$companyOwner) {
            return redirect()->back()->with('error', 'Company owner not found.');
        }

        $companyType = $companyOwner->company_type;

        return view('backend.company_transactions.edit', compact('companyOwner', 'companyType'));
    }

    /**
     * حفظ تحديث إعدادات الشركة
     */
    public function update(Request $request)
    {
        $currentUser = auth()->user();
        $companyOwner = User::where('company_id', $currentUser->company_id)
            ->where('company_owner', 1)
            ->first();

        if (!$companyOwner) {
            return redirect()->back()->with('error', 'Company owner not found.');
        }

        $companyType = $companyOwner->company_type;

        // ========== التحقق من البيانات حسب نوع الشركة ==========
        if ($companyType == \App\Enums\CompanyType::DELIVERY) {
            // شركة توصيل فقط
            $validator = Validator::make($request->all(), [
                'delivery_rate_per_km' => 'required|numeric|min:0',
                'company_percentage' => 'required|numeric|min:0|max:100',
                'delivery_worker_percentage' => 'required|numeric|min:0|max:100',
            ], [
                'delivery_rate_per_km.required' => 'Delivery rate per km is required.',
                'delivery_rate_per_km.numeric' => 'Delivery rate per km must be a number.',
                'delivery_rate_per_km.min' => 'Delivery rate per km must be at least 0.',
                'company_percentage.required' => 'Company percentage is required.',
                'company_percentage.numeric' => 'Company percentage must be a number.',
                'company_percentage.min' => 'Company percentage must be at least 0.',
                'company_percentage.max' => 'Company percentage cannot exceed 100%.',
                'delivery_worker_percentage.required' => 'Delivery worker percentage is required.',
                'delivery_worker_percentage.numeric' => 'Delivery worker percentage must be a number.',
                'delivery_worker_percentage.min' => 'Delivery worker percentage must be at least 0.',
                'delivery_worker_percentage.max' => 'Delivery worker percentage cannot exceed 100%.',
            ]);

        } else {
            // شركة شحن (shipping)
            $validator = Validator::make($request->all(), [
                'rate_per_kg' => 'required|numeric|min:0',
                'delivery_rate_per_km' => 'required|numeric|min:0',
                'company_percentage' => 'required|numeric|min:0|max:100',
                'delivery_worker_percentage' => 'required|numeric|min:0|max:100',
            ], [
                'rate_per_kg.required' => 'Rate per kg is required.',
                'rate_per_kg.numeric' => 'Rate per kg must be a number.',
                'rate_per_kg.min' => 'Rate per kg must be at least 0.',
                'delivery_rate_per_km.required' => 'Delivery rate per km is required.',
                'delivery_rate_per_km.numeric' => 'Delivery rate per km must be a number.',
                'delivery_rate_per_km.min' => 'Delivery rate per km must be at least 0.',
                'company_percentage.required' => 'Company percentage is required.',
                'company_percentage.numeric' => 'Company percentage must be a number.',
                'company_percentage.min' => 'Company percentage must be at least 0.',
                'company_percentage.max' => 'Company percentage cannot exceed 100%.',
                'delivery_worker_percentage.required' => 'Delivery worker percentage is required.',
                'delivery_worker_percentage.numeric' => 'Delivery worker percentage must be a number.',
                'delivery_worker_percentage.min' => 'Delivery worker percentage must be at least 0.',
                'delivery_worker_percentage.max' => 'Delivery worker percentage cannot exceed 100%.',
            ]);
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ========== التحقق من مجموع النسب ==========
        $totalPercentage = $request->company_percentage + $request->delivery_worker_percentage;
        if ($totalPercentage > 100) {
            return redirect()->back()
                ->with('error', 'The total of company percentage and delivery worker percentage cannot exceed 100%.')
                ->withInput();
        }

        // ========== تحديث البيانات ==========
        $updateData = [
            'delivery_rate_per_km' => $request->delivery_rate_per_km,
            'company_percentage' => $request->company_percentage,
            'delivery_worker_percentage' => $request->delivery_worker_percentage,
        ];

        // إضافة rate_per_kg فقط إذا كانت شركة شحن
        if ($companyType != \App\Enums\CompanyType::DELIVERY) {
            $updateData['rate_per_kg'] = $request->rate_per_kg;
        }

        $companyOwner->update($updateData);

        return redirect()->route('company.transactions.index')
            ->with('success', 'Company transaction settings updated successfully!');
    }
}

