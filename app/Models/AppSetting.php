<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = ['key','value'];
    public $timestamps = true;

    public static function get(string $key, $default = null) {
        $row = static::where('key', $key)->first();
        return $row ? json_decode($row->value, true) : $default;
    }

    public static function set(string $key, $value): void {
        static::updateOrCreate(['key' => $key], ['value' => json_encode($value)]);
    }
}
