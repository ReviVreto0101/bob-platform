<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeachDistributionZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'beach_id',
        'manual_beach_id',
        'beach_template_id',
        'distributed_umbrellas',
    ];

    protected $casts = [
        'distributed_umbrellas' => 'array',
    ];

    public function beach()
    {
        return $this->belongsTo(Beach::class);
    }
    
    public function manualBeach()
    {
        return $this->belongsTo(ManualBeach::class);
    }
    
    public function beachTemplate()
    {
        return $this->belongsTo(BeachTemplate::class);
    }
}
