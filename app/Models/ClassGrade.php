<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassGrade extends Model
{
    protected $fillable = [
        'name',
        'level',
        'section',
        'teacher_id',
        'academic_year',
        'max_students',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_grade_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'class_grade_id');
    }
}
