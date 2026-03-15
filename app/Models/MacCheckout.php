<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MacCheckout extends Model
{
    use HasFactory;

    protected $fillable = [
        'mac_code', 'user_id', 'taken_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
