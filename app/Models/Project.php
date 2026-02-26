<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'api_key',
        'provider',
        'provider_config',
        'is_active',
    ];

    protected $casts = [
        'provider_config' => 'array',
        'is_active' => 'boolean',
    ];

    public function smsMessages()
    {
        return $this->hasMany(SmsMessage::class);
    }

}
