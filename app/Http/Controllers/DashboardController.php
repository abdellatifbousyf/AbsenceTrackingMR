<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * ============================================================================
 * متحكم لوحة التحكم (DashboardController)
 * ============================================================================
 * الوظيفة: توجيه كل مستخدم للوحة التحكم المناسبة لدوره في النظام
 *
 * الأدوار المتاحة:
 * - director (المدير): صلاحيات كاملة
 * - guard (الحارس العام): تسجيل الغياب اليومي
 * - teacher (الأستاذ): تسجيل غياب حصصه
 * - student (التلميذ): عرض سجله فقط
 * ============================================================================
 */
class DashboardController extends Controller
{
    /**
     * دالة التوجيه الذكي حسب دور المستخدم
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect()
    {
        // 1️⃣ جلب المستخدم الحالي المسجل في النظام
        $user = auth()->user();

        // 2️⃣ استخدام match لتحديد المسار بناءً على دور المستخدم
        // match: بديل حديث لـ switch-case في PHP 8+
        return match($user->role) {

            // إذا كان المستخدم مديراً → حوّله للوحة المدير
            'director' => redirect()->route('director.dashboard'),

            // إذا كان حارساً عاماً → حوّله للوحة الحارس
            'guard'    => redirect()->route('role.dashboard', ['role' => 'guard']),

            // إذا كان أستاذاً → حوّله للوحة الأستاذ
            'teacher'  => redirect()->route('role.dashboard', ['role' => 'teacher']),

            // إذا كان تلميذاً → حوّله للوحة التلميذ
            'student'  => redirect()->route('student.dashboard'),

            // أي دور آخر (افتراضي) → حوّله للصفحة الرئيسية
            default    => redirect('/'),
        };
    }
}
