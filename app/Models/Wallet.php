<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['name', 'currency', 'balance'];

    protected $casts = [
        'balance' => 'integer', // stored in minor units (e.g. cents)
    ];
}
