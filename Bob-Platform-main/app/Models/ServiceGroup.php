<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceGroup extends Model
{
    use HasFactory;

    const INACTIVE = 0;
    const ACTIVE = 1;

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

    public function scopeStatus($query, $status = null)
{
    if (!is_null($status)) {
        $query->where('status', $status);
    }
    return $query;
}

    public function services()
    {
        return $this->hasMany(Service::class, 'group_id')->orderBy('name');
    }
}
