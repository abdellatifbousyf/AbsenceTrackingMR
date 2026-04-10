<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = [
        'user_id', 'class_id', 'absence_date', 'status', 'recorded_by'
    ];

    /**
     * العلاقة: الغياب ينتمي لتلميذ
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة: الغياب ينتمي لقسم
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }

    /**
     * العلاقة: من سجّل هذا الغياب؟
     */
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
