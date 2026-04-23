<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_contact',
        'menu_id',
        'quantity',
        'total_cost',
        'status',
        'balance_due',
        'payment_status',
        'user_id',
    ];

    protected $casts = [
        'total_cost' => 'decimal:2',
        'balance_due' => 'decimal:2',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
