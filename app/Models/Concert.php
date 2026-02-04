<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $table = 'concerts';
    protected $fillable = [
        'title',
        'date',
        'time',
    ];

    public function zones()
    {
        return $this->belongsToMany(Zone::class, 'concert_zone')
            ->withPivot('is_active', 'row_count', 'capacity', 'price');
    }

}
