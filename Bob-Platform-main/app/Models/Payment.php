<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'user_id',
        'reservation_id',
        'cash_on_delivery',
        'bank_transfer',
        'payment_id',
        'customer_id',
        'amount',
        'currency',
        'description',
        'invoice_id',
        'failure_message',
        'refund_id',
        'card_last_four',
        'card_brand',
        'ip_address',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
