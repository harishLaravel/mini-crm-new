<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Company extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'password',
        'email',
        'logo',
        'website',
        'is_deleted',
    ];

    protected $hidden = [
        'password',
    ];
}
