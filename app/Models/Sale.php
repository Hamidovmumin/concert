<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sale extends Model
{
    use HasFactory;
    protected $fillable = [
        'concert_id',
        'user_id',
        'ticket_type',
        'quantity',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total_price' => 'decimal:2',
    ];

    /**
     * Hər satış bir konsertə aiddir
     */
    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }

    /**
     * Hər satış bir istifadəçiyə aiddir (opsional)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
