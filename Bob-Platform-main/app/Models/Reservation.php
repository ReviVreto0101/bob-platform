<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'beach_id',
        'reservation_number',
        'name',
        'lastname',
        'phone',
        'email',
        'arrive_time',
        'service_id',
        'promo_code',
        'cash_pay',
        'credit_card_pay',
        'status',
        'umbrella_id',
        'start_date',
        'end_date',
        'commission_rate',
        'commission_price',
        'total_price',
        'invoice_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class);
    }

    public function reservationUmbrella()
    {
        return $this->belongsToMany(Umbrella::class, 'reservation_umbrella')
                    ->withPivot('start_date', 'end_date');
    }

    public function reservationBeach(){
        return $this->belongsTo(ReservationUmbrella::class,'id','reservation_id');
    }

    public function beach(){
        return $this->hasOne(Beach::class,'id','beach_id');
    }
    
}
