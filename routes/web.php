<?php

/**
 * ============================================================================
 * نظام تتبع الغيابات - مؤسسة مولاي رشيد (AbsenceTrackingMR)
 * ============================================================================
 * هذا الملف يحتوي على جميع مسارات التطبيق (Routes)
 * كل مسار يحدد:
 * - نوع الطلب (GET, POST, etc.)
 * - الرابط (URL)
 * - التحكم (Controller) أو الدالة المنفذة
 * - الصلاحيات المطلوبة (Middleware)
 * ============================================================================
 */

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| المسارات العامة (لا تتطلب تسجيل دخول)
|--------------------------------------------------------------------------
*/

/**
 * الصفحة الرئيسية للموقع
 * المنطق:
 * - إذا كان الزائر مسجلاً للدخول → حوّله للوحة التحكم المناسبة لدوره
 * - إذا كان زائراً (غير مسجل) → حوّله لصفحة تسجيل الدخول
 */
Route::get('/', function () {
    // auth()->check() ترجع true إذا كان المستخدم مسجلاً
    return auth()->check()
        ? redirect()->route('dashboard.redirect')  // تحويل للمستخدم المسجل
        : redirect()->route('login');               // تحويل للزائر
})->name('home');  // اسم المسار يُستخدم في الروابط الداخلية

/**
 * مسار عرض صفحة تسجيل الدخول
 * middleware('guest'): يمنع المستخدمين المسجلين من رؤية صفحة الدخول مرة أخرى
 */
Route::get('/login', function () {
    return view('auth.login');  // يعرض ملف: resources/views/auth/login.blade.php
})->name('login')->middleware('guest');

/**
 * مسار معالجة بيانات تسجيل الدخول (عند ضغط زر "دخول")
 * يستقبل طلب POST من نموذج الدخول
 */
Route::post('/login', function (\Illuminate\Http\Request $request) {

    // 1️⃣ التحقق من صحة البيانات المرسلة
    $credentials = $request->validate([
        'email'    => ['required', 'email'],      // البريد مطلوب ويجب أن يكون بصيغة صحيحة
        'password' => ['required'],               // كلمة المرور مطلوبة
    ], [
        // رسائل خطأ مخصصة (اختياري)
        'email.required'    => 'البريد الإلكتروني مطلوب',
        'password.required' => 'كلمة المرور مطلوبة',
    ]);

    // 2️⃣ محاولة تسجيل الدخول باستخدام البيانات
    // Auth::attempt() ترجع true إذا كانت البيانات صحيحة
    if (Auth::attempt($credentials, $request->boolean('remember'))) {

        // 3️⃣ تجديد معرف الجلسة (أمان: لمنع تثبيت الجلسة Session Fixation)
        $request->session()->regenerate();

        // 4️⃣ تحويل المستخدم للوحة التحكم المناسبة لدوره
        return redirect()->intended(route('dashboard.redirect'));
    }

    // 5️⃣ إذا فشلت البيانات → العودة لصفحة الدخول مع رسالة خطأ
    return back()->withErrors([
        'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
    ])->onlyInput('email');  // الإبقاء على قيمة البريد في الحقل

})->middleware('guest')->name('login.store');

/**
 * مسار تسجيل الخروج
 * يتطلب أن يكون المستخدم مسجلاً (middleware: auth)
 */
Route::post('/logout', function (\Illuminate\Http\Request $request) {

    // 1️⃣ تسجيل الخروج من النظام
    Auth::logout();

    // 2️⃣ إلغاء الجلسة الحالية
    $request->session()->invalidate();

    // 3️⃣ تجديد رمز CSRF (أمان: لمنع هجمات CSRF)
    $request->session()->regenerateToken();

    // 4️⃣ التحويل للصفحة الرئيسية
    return redirect('/');

})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| المسارات المحمية (تتطلب تسجيل دخول)
|--------------------------------------------------------------------------
*/

/**
 * جميع المسارات داخل هذه المجموعة تتطلب:
 * - تسجيل دخول (middleware: auth)
 */
Route::middleware(['auth'])->group(function () {

    /**
     * مسار التوجيه الذكي حسب دور المستخدم
     * يُستخدم بعد تسجيل الدخول لتحويل كل مستخدم للوحة المناسبة
     * مثال: المدير → لوحة المدير، التلميذ → لوحة التلميذ
     */
    Route::get('/dashboard/redirect', [DashboardController::class, 'redirect'])
         ->name('dashboard.redirect');

    /**
     * لوحة التحكم الموحدة (اختيارية)
     * يمكن استخدامها كصفحة وسيطة
     */
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | مسارات المدير (Director)
    |--------------------------------------------------------------------------
    | الصلاحيات: المدير فقط (role:director)
    | prefix: جميع الروابط تبدأ بـ /director
    */
    Route::middleware('role:director')
         ->prefix('director')
         ->name('director.')  // أسماء المسارات تبدأ بـ director.
         ->group(function () {

        /**
         * لوحة تحكم المدير الرئيسية
         * تعرض:
         * - إحصائيات عامة (عدد المستخدمين، الغيابات اليومية...)
         * - آخر تسجيلات الغياب
         * - روابط الإدارة
         */
        Route::get('/', function() {
            // 1️⃣ جلب إجمالي عدد المستخدمين في النظام
            $totalUsers = \App\Models\User::count();

            // 2️⃣ جلب عدد الغائبين اليوم
            $todayAbsences = \App\Models\Absence::whereDate('absence_date', today())
                ->where('status', 'absent')
                ->count();

            // 3️⃣ جلب عدد المتأخرين اليوم
            $todayLates = \App\Models\Absence::whereDate('absence_date', today())
                ->where('status', 'late')
                ->count();

            // 4️⃣ جلب عدد الحاضرين اليوم
            $todayPresent = \App\Models\Absence::whereDate('absence_date', today())
                ->where('status', 'present')
                ->count();

            // 5️⃣ جلب آخر 10 تسجيلات غياب مع بيانات المستخدم والقسم
            // with() تُستخدم لتحميل العلاقات (Eager Loading) لتجنب مشكلة N+1
            $latestAbsences = \App\Models\Absence::with(['user', 'class', 'recorder'])
                ->latest()  // الترتيب تنازلياً حسب created_at
                ->take(10)  // أخذ 10 سجلات فقط
                ->get();

            // 6️⃣ عرض لوحة التحكم مع تمرير البيانات
            return view('director.dashboard', compact(
                'totalUsers',
                'todayAbsences',
                'todayLates',
                'todayPresent',
                'latestAbsences'
            ));

        })->name('dashboard');  // الاسم الكامل: director.dashboard

        /**
         * صفحة إدارة المستخدمين
         * تعرض قائمة بجميع المستخدمين مع إمكانية التعديل والحذف
         */
        Route::get('/users', function() {
            // جلب جميع المستخدمين مع بيانات أقسامهم
            // paginate(15): تقسيم النتائج لصفحات (15 مستخدم في كل صفحة)
            $users = \App\Models\User::with('class')->paginate(15);

            return view('director.users.index', compact('users'));
        })->name('users');  // الاسم الكامل: director.users
    });

    /*
    |--------------------------------------------------------------------------
    | مسارات الحارس العام والأستاذ (Guard & Teacher)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:guard,teacher')->group(function () {

        /**
         * لوحة التحكم للحارس/الأستاذ
         * {role}: معامل ديناميكي يأخذ قيمة 'guard' أو 'teacher'
         */
        Route::get('/{role}/dashboard', function($role){
            // عرض ملف العرض المناسب للدور
            // مثال: إذا كان الدور guard → يعرض guard.dashboard
            return view("{$role}.dashboard");
        })->name('role.dashboard');

        /**
         * نموذج تسجيل الغياب
         * يعرض صفحة لاختيار القسم وتسجيل حضور التلاميذ
         */
        Route::get('/absences/create', function() {
            // جلب جميع الأقسام مرتبة أبجدياً
            $classes = \App\Models\ClassModel::orderBy('name')->get();

            // قائمة المواد الدراسية (يمكن جلبها من قاعدة البيانات لاحقاً)
            $subjects = [];

            // عرض نموذج التسجيل مع البيانات
            return view('guard.absences.create', compact('classes', 'subjects'));
        })->name('absences.create');
    });

    /*
    |--------------------------------------------------------------------------
    | مسارات التلميذ (Student)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')
         ->prefix('student')
         ->name('student.')
         ->group(function () {

        /**
         * لوحة تحكم التلميذ
         * تعرض معلوماته الشخصية وملخص حضوره
         */
        Route::get('/dashboard', function(){
            return view('student.dashboard');
        })->name('dashboard');

        /**
         * سجل الغياب الخاص بالتلميذ
         * يستخدم StudentController لعرض البيانات
         */
        Route::get('/absences', [\App\Http\Controllers\StudentController::class, 'myAbsences'])
            ->name('absences');
    });
});

/*
|--------------------------------------------------------------------------
| مسارات API الداخلية (للتعامل مع JavaScript)
|--------------------------------------------------------------------------
*/

/**
 * API لجلب تلاميذ قسم معين
 * يُستخدم في نموذج تسجيل الغياب لجلب القائمة ديناميكياً
 * مثال: /api/classes/1/students
 */
Route::middleware(['auth'])
    ->get('/api/classes/{class}/students', [\App\Http\Controllers\Api\ClassController::class, 'students']);

/**
 * مسار حفظ بيانات الغياب
 * يتطلب:
 * - تسجيل دخول
 * - صلاحية الحارس أو الأستاذ فقط
 */
Route::middleware(['auth', 'role:guard,teacher'])
    ->post('/absences/store', [\App\Http\Controllers\AbsenceController::class, 'store'])
    ->name('absences.store');
