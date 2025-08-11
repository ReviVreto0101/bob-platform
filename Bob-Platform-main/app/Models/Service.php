<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    const INACTIVE = 0;
    const ACTIVE = 1;
   

    protected $fillable = [
        'name',
        'status',
        'image'
    ];


    public function scopeStatus($query, $status = null)
    {
        if (!is_null($status)) {
            $query->where('status', $status);
        }
        return $query;
    }

    public function beaches()
    {
        return $this->belongsToMany(Beach::class, 'beach_services');
    }

    public function group(){

        return $this->hasOne(ServiceGroup::class, 'id', 'group_id');
    }

    public function statusBadge()
    {

        $html = '';
        if ($this->status == 1) {

            $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
        } else {

            $html = '<span class="badge badge--danger">' . trans('Deactive') . '</span>';
        }
        return $html;
    }

    


   
}
