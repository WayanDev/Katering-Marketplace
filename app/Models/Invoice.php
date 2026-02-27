<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['order_id','invoice_no','issued_at','status','total','pdf_path'];

    protected $casts = ['issued_at' => 'datetime'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
