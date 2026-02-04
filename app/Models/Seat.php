<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{

    protected $fillable = [
        'zone_id',
        'row',
        'count',
        'price',
        'is_sold',
    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}
