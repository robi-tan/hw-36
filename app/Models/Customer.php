<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;

class Customer extends Authenticatable
{
    protected $guarded = [
        'id'
    ];
}
