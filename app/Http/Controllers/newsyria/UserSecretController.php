<?php

namespace App\Http\Controllers\newsyria;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\SecretType;
use App\Models\UserSecret;
class UserSecretController extends Controller
{
     public function index()
    {
        // جلب المفاتيح الحالية للمستخدم
      $secrets = auth()->user()->secrets()->get()->mapWithKeys(function ($item) {
    // يحاول أخذ القيمة كنص، وإذا كان Enum يأخذ قيمته الداخلية
    $key = is_string($item->secret_type) ? $item->secret_type : $item->secret_type->value;
    return [$key => $item];
});
        return view('settings.secrets', compact('secrets'));
    }

    public function store(Request $request)
    {
        // التحقق من المدخلات
        $request->validate([
            'secrets' => 'required|array',
        ]);

        foreach ($request->secrets as $type => $value) {
            if (!empty($value)) {
                // تحديث أو إنشاء السجل (UpdateOrCreate)
                UserSecret::updateOrCreate(
                    ['user_id' => auth()->id(), 'secret_type' => $type],
                    ['secret' => $value]
                );
            }
        }

        return back()->with('success', 'تم حفظ المفاتيح بنجاح!');
    }
}
