<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'position_id',
        'employee_code',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone',
        'address',
        'hire_date',
        'salary',
        'status',
    ];
    // Employee belongs to one User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Employee belongs to one Department
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // Employee belongs to one Position
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function profile():HasOne
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    public function attendances(): HasMany
{
    return $this->hasMany(Attendance::class);
}
public function leaveRequest() : HasMany {
    return $this->hasMany(LeaveRequest::class);
}
}
