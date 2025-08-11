<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    use HasFactory;

    const UNREAD = 0;
    const READ = 1;


    public function user()
    {
    	return $this->belongsTo(User::class);
    }
   
}
