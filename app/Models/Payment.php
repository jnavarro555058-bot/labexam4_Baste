<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount_paid',
        'amount_given',
        'status',
        'change',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'amount_given' => 'decimal:2',
        'change' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
