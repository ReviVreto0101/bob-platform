<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualBeach extends Model
{
    use HasFactory;

    protected $fillable = [
        'beach_id',
        'zone',
        'columns',
        'umbrellas_per_row'
    ];

    public function beach()
    {
        return $this->belongsTo(Beach::class);
    }
}
