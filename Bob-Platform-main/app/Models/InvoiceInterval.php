<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceInterval extends Model
{
    use HasFactory;

    protected $fillable = [
        'beach_id',
        'interval_days',
        'next_invoice_date',
        'last_invoice_generated_at'
    ];

    public function beach()
    {
        return $this->belongsTo(Beach::class, 'beach_id', 'id');
    }
}
