<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingUpdate extends Model
{
    protected $fillable = ['order_id', 'stage', 'description', 'photo_url'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
