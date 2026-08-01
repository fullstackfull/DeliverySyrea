<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

  
    // Auth login 
    public function login(Request $request)
    {
    
        // Active Remember me 24 houre
        if($request->remember != null)
        {
            Cookie::queue('useremail',$request->email,1440);
            Cookie::queue('userpassword',$request->password,1440);
        }
        else
        {
            Cookie::queue(Cookie::forget('useremail'));
            Cookie::queue(Cookie::forget('userpassword'));
        }
        
        $this->validateLogin($request);

        $user    = User::where(function($query)use ($request){
            $query->where('email',$request->email);
            $query->orWhere('mobile',$request->email);
        })->first();
        




        if(tenant()):
            if($user && $user->user_type == UserType::SUPER_ADMIN):
                return $this->sendFailedLoginResponse($request);
            elseif($user && $user->company_id != settings()->id): 
                return $this->sendFailedLoginResponse($request);
            endif;
           
        else: 
         
            if($user && $user->user_type != UserType::SUPER_ADMIN): 
                return redirect()->to(scheme_name($user->tenantDetails->domains[0]->domain));
                // return $this->sendFailedLoginResponse($request);
            endif;
        endif;
         
        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            } 
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
        

    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function credentials(Request $request)
    {
         
        if(tenant()): 
          
            if(is_numeric($request->get('email')))
            {
                return [ 
                        'mobile'        => $request->get('email'),
                        'company_id'    => settings()->id,
                        'password'      => $request->get('password'),
                        'status'        => '1', 
                        'verification_status' => '1'
                     ];
            }
            return [
                    'email'               => $request->get('email'),
                    'company_id'          => settings()->id,
                    'password'            => $request->get('password'),
                    'status'              => '1',
                    'verification_status' => '1'
                ];
         
        else:  
            if(is_numeric($request->get('email')))
            {
                return ['mobile' => $request->get('email'),'password' => $request->get('password'), 'status' => '1', 'verification_status' => '1' ];
            }
            return ['email' => $request->get('email'),'password' => $request->get('password'), 'status' => '1', 'verification_status' => '1'];
        endif;
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //new test sala 
    
    public function secureLoginViaPost(Request $request)
{
    $userId = $request->input('user_id');
    $loginToken = $request->input('login_token'); // التوكن الذي أرسلناه سابقاً

    if (!$userId) {
        return "خطأ: لم يتم إرسال user_id.";
    }

    // 1. جلب المستخدم
    $user = \App\Models\User::find($userId);
    
    if (!$user) {
        return "خطأ: المستخدم غير موجود.";
    }

    // 2. التحقق من التوكن المؤقت (لضمان الأمن وعدم التلاعب)
    if ($user->temporary_login_token !== $loginToken || now()->greaterThan($user->token_expires_at)) {
        return "خطأ: توكن الدخول غير صالح أو منتهي الصلاحية.";
    }

    // 3. التحقق من وجود المتجر (هنا الحل للخطأ الذي واجهته)
    // إذا كنت لا تزال تريد استخدام علاقة ->user، تأكد أولاً أن المودل صحيح
    if (!$user->merchant) { // تأكد من اسم العلاقة في مودل المستخدم (هل هي merchant أم merchants؟)
        return "خطأ: لا يوجد متجر مرتبط بهذا المستخدم في قاعدة البيانات.";
    }

    // 4. تسجيل الدخول
    \Illuminate\Support\Facades\Auth::login($user);

    // 5. إعادة تعيين التوكن لمرة واحدة (لزيادة الأمان)
    $user->update(['temporary_login_token' => null]);

    return redirect('/dashboard');
}
    public function secureLoginViaPost11(Request $request)
    {
        // 1. فحص أولي: هل الطلب وصل؟
        $userId = $request->input('user_id');
        
        if (!$userId) {
            return "خطأ: لم يتم إرسال user_id في الطلب.";
        }

        // 2. جلب المستخدم
        $user = \App\Models\User::find($userId);
        
        if (!$user) {
            return "خطأ: المستخدم غير موجود.";
        }

        // 3. تسجيل الدخول
        \Illuminate\Support\Facades\Auth::login($user);

        // 4. التأكد من النجاح
        if (\Illuminate\Support\Facades\Auth::check()) {
            return redirect('/dashboard'); // أو الـ redirect المناسب لديك
        }

        return "خطأ: فشل تسجيل الدخول.";
    }

    // دالة جديدة لتسجيل الدخول التلقائي عبر التوكن (قادم من سلة)
    public function autoLoginViaToken(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'رمز الدخول غير موجود.');
        }

        // البحث عن التاجر باستخدام التوكن
        $user = User::where('temporary_login_token', $token)
            ->where('token_expires_at', '>', now())
            ->where('status', '1') // التحقق من حالة الحساب بناءً على شروطك
            ->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'الرابط منتهي الصلاحية أو الحساب غير مفعل.');
        }

        // مسح التوكن فوراً لزيادة الأمان
        $user->update([
            'temporary_login_token' => null,
            'token_expires_at'      => null
        ]);

        // التأكد من أن التاجر في الدومين الصحيح الخاص به (اختياري لزيادة الأمان)
        if(tenant() && $user->company_id != settings()->id) {
            return redirect()->route('login')->with('error', 'غير مصرح لك بالدخول إلى هذا النطاق.');
        }

        // تسجيل الدخول
        Auth::login($user);

        // التوجيه إلى لوحة التحكم
        return redirect($this->redirectTo)->with('success', 'تم ربط متجرك بسلة وتسجيل الدخول بنجاح!');
    }
    
    //end test sala
    
    
    
    
    
    
    
    
    
    
    
    
    
}
