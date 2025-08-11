<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Beach extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'beaches';

    protected $fillable = [
        'business_id',
        'name',
        'location',
        'address',
        'description',
        'type',
        'build_type',
        'umbrella_number',
        'umbrella_price',
        'umbrella_type_id',
        'map_link',
        'latitude',
        'longitude',
        'deleted_at'
  
    ];

    public function zones()
    {
        return $this->hasMany(BeachDistributionZone::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'beach_services');
    }

    public function umbrellas()
    {
        return $this->hasMany(Umbrella::class);
    }

    public function manualBeaches()
    {
        return $this->hasMany(ManualBeach::class);
    }

    public function beachImages()
    {
        return $this->hasMany(BeachImage::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    
    public function reservationUmbrellas()
    {
        return $this->hasMany(ReservationUmbrella::class);
    }

    public function business(){

        return $this->hasOne(Business::class,'id','business_id');
      
    }

    public function commision(){

        return $this->hasOne(BeachCommission::class,'beach_id','id');
      
    }

    public function invoiceInterval()
    {
        return $this->hasOne(InvoiceInterval::class, 'beach_id', 'id');
    }

    public function visits()
    {
        return $this->hasMany(BeachVisit::class);
    }
}

