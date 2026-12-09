<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    
    protected $fillable = [
        'employee_id',
        'profile_image',
        'bio',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
