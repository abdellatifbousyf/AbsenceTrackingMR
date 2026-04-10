<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * معالجة الطلب والتحقق من دور المستخدم
     * @param string ...$roles الأدوار المسموح لها بالدخول
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // إذا لم يكن مسجلاً أو دوره غير موجود في القائمة المسموحة
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة');
        }
        return $next($request);
    }
}
