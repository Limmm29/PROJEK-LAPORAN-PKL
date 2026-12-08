<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'school_code',
        'school_name',
        'npsn',
        'school_level',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'principal_name',
        'is_active',
    ];

    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class);
    }

    public function teacherProfiles(): HasMany
    {
        return $this->hasMany(TeacherProfile::class);
    }

    public function userSchoolRoles(): HasMany
    {
        return $this->hasMany(UserSchoolRole::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(Template::class);
    }
}
