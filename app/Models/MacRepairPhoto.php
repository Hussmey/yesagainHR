<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MacRepairPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'mac_repair_id',
        'photo_path',
    ];

    public function macRepair()
    {
        return $this->belongsTo(MacRepair::class);
    }
}
