<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = [
    'customer_id',
    'product_name',
    'quantity',
    'total_price',
    'status'
];

public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function whatsappLogs()
{
    return $this->hasMany(WhatsappLog::class);
}
}
