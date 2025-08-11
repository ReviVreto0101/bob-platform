<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\AcceptHeader;

class BusinessApplication extends Model
{
    use HasFactory;

    const FORM = 'form';
    const PHONE = 'phone';
    
    Const PENDIG = 0;
    const ACCEPTED = 1;
    const REJECTED = 2;
    

   
    public function statusBadge( $type)
    {

        $html = '';
        if ($type == "form") {
            
                $html = '<span class="badge badge--success">' . trans('Form') . '</span>';
            
        } else {
            
                $html = '<span class="badge badge--primary">' . trans('Phone') . '</span>';
           
        }
        return $html;
    }

   
}
