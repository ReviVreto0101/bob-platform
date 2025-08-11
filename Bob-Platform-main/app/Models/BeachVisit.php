<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeachVisit extends Model
{
    use HasFactory;

    protected $fillable = ['beach_id', 'visitor_ip', 'visited_at'];

    public function beach()
    {
        return $this->belongsTo(Beach::class);
    }
}
