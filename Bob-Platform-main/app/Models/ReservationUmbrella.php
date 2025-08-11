<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationUmbrella extends Model
{
    use HasFactory;

    protected $table = 'reservation_umbrella';

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
    
    public function umbrella()
    {
        return $this->belongsTo(Umbrella::class);
    }
    
    public function beach()
    {
        return $this->belongsTo(Beach::class);
    }
}
