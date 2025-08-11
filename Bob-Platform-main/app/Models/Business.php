<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    const DEACTIVE = 0;
    const ACTIVE = 1;


    public function beach()
    {
        return $this->hasOne(Beach::class);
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


    public function users()
    {
        return $this->belongsToMany(User::class, 'business_users', 'business_id', 'user_id')
            ->withPivot('beach_id', 'image', 'role', 'position','permissions');
    }


    public function staffBadge($role)
    {

        $html = '';
        if ($role == "Beach Manager") {

            $html = '<span class="role-badge-green">' . trans('Beach Manager') . '</span>';
        } elseif($role == 'General Manager') {

            $html = '<span class="role-badge-orange">' . trans('General Manager') . '</span>';
        }else {
            $html = '<span class="role-badge-blue">' . trans('Main Manager') . '</span>';
        }
        return $html;
    }
}
