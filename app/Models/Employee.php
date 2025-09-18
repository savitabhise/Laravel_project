<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'position',
        'company_id',
        'manager_id',
        'country',
        'state',
        'city',
        'address',
    ];

    // Relationship: an employee belongs to a company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Relationship: an employee may have a manager (who is also an employee)
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    // Relationship: an employee may manage other employees
    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }
}
