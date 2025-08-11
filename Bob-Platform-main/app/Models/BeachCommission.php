<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BeachCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'beach_id',
        'commission',

    ];
    public function beach(){

        return $this->hasOne(Beach::class,'id','beach_id');
    }
}
