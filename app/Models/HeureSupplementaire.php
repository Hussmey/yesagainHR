<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HeureSupplementaire extends Model
{
    use HasFactory;

    protected $table = 'heures_supplementaires';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
