<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MacRepair extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mac_code',
        'repaired_at',
        'status',
        'faulty_location',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(MacRepairPhoto::class);
    }
}
