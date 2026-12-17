<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [
        'phone', 'whatsapp', 'email', 'website', 'address', 'hours', 'maps_url',
        'instagram', 'facebook', 'youtube',
    ];
}
