<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_number',
        'position',
        'department',
        'contract_type',
        'hire_date',
        'end_date',
        'salary_base',
        'hourly_rate',
        'site',
        'status',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'end_date'  => 'date',
        'salary_base' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
