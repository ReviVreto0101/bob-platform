<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeachImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'beach_id',
        'image',
    ];
}
