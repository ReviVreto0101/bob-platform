<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;


    public function statusBadge($status, $type)
    {

        $html = '';
        if ($type == "default") {
            if ($status == 1) {
                $html = '<span class="badge badge--success">' . trans('Default') . '</span>';
            } elseif ($status == 0) {
                $html = '';
            }
        } else {
            if ($this->status == 1) {
                $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
            } elseif ($this->status == 0) {
                $html = '<span class="badge badge--danger">' . trans('Inactive') . '</span>';
            }
        }
        return $html;
    }
}
