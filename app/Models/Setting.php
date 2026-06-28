<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $fillable = [
        'logo',
        'favicon',
        'name',
        'description',
        'email',
        'phone',
        'address',
        'facebook',
        'twitter',
        'instagram',
        'youtube',
        'tiktok',
    ];
    public static function CheckSetting()
        {
            return self::firstOrCreate(['id' => 1]);
        }
}
