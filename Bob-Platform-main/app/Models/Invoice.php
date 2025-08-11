<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    const PENDING = 'pending';
    const PAID = 'paid';


    protected $fillable = [
        
        'beach_id',
        'invoice_number',
        'reservation_count',
        'total_price',
        'commission_rate',
        'commission_price',
        'status',

    ];

    public function beach(){

        return $this->hasOne(Beach::class,'id','beach_id');
    }

    public function statusBadge()
    {

        $html = '';
        if ($this->status == 'paid') {

            $html = '<span class="badge badge--success">' . trans('Paid') . '</span>';
        } else {

            $html = '<span class="badge badge--pending">' . trans('Pending') . '</span>';
        }
        return $html;
    }


    public function reservations(){
        return $this->hasMany(Reservation::class, 'invoice_id', 'id');
    }

    


}
