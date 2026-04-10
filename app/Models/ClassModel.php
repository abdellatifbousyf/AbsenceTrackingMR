<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $fillable = ['name', 'level'];

    /**
     * العلاقة: القسم يحتوي على تلاميذ فقط
     */
    public function students()
    {
        return $this->hasMany(User::class, 'class_id')->where('role', 'student');
    }

    /**
     * العلاقة: القسم لديه سجلات غياب
     */
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }
}
