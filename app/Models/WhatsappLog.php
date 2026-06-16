<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $fillable = [
    'order_id',
    'phone',
    'message',
    'status',
    'sent_at'
];

public function order()
{
    return $this->belongsTo(Order::class);
}
}
