<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // الحقول المسموح تعبئتها جماعياً
    protected $fillable = [
        'name', 'email', 'password', 'role', 'class_id', 'phone'
    ];

    // الحقول المخفية عند تحويل المودل لـ JSON
    protected $hidden = ['password', 'remember_token'];

    // تحويل أنواع البيانات تلقائياً
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * العلاقة: المستخدم ينتمي لقسم (خاص بالتلميذ)
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * العلاقة: المستخدم لديه سجلات غياب (كطالب)
     */
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    /**
     * العلاقة: المستخدم سجّل غيابات أخرى (كحارس/أستاذ/مدير)
     */
    public function recordedAbsences()
    {
        return $this->hasMany(Absence::class, 'recorded_by');
    }
}
