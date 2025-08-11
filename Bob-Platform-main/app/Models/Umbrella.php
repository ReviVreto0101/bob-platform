<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 
use App\Enums\UmbrellaStatus;

class Umbrella extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'beach_id',
        'zone_id',
        'row',
        'column',
        'unique_number',
        'price',
        'service_price',
        'service_id',
        'distribution_zone_id',

    ];

    protected $casts = [
        'status' => UmbrellaStatus::class,
    ];

    public function beach()
    {
        return $this->belongsTo(Beach::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function extraServices()
    {
        return $this->belongsToMany(ExtraService::class, 'umbrella_services');
    }

    public function distributionZone()
    {
        return $this->belongsTo(BeachDistributionZone::class, 'distribution_zone_id'); // Assuming this is the correct foreign key
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

}
