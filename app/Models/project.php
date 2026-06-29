<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // قمنا بإضافة هذا السطر لاستخدامه في علاقات الـ Many

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'department_id',
        'supervisor_id',
        'status'
    ];

    /**
     * علاقة المشروع بالقسم
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * علاقة المشروع بالمشرف الاكاديمي
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class);
    }

    /**
     * علاقة المشروع بالملفات المرفوعة من الطلاب
     */
    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class);
    }

    /**
     * العلاقة المفقودة: المشروع يمتلك العديد من الطلاب (Group Members)
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
        // ملاحظة: هذا يفترض أن جدول students يحتوي على حقل خارجي باسم project_id ليربط الطالب بمشروعه.
    }
}