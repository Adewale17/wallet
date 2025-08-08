<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_id',
        'type',
        'amount',
        'status',
        'reference',
        'balance_before',
        'balance_after',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
