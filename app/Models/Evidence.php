<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    protected $table = 'evidence'; 
    protected $primaryKey = 'id_evidence';

    protected $fillable = [
        'id_order',
        'type',
        'photo_url', 
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }
}