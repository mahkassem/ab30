<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedgerEntry extends Model
{
    protected $fillable = [
        'source_wallet_id',
        'dest_wallet_id',
        'amount',
        'currency',
        'reference',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];
}
