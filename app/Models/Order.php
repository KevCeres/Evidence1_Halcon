<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'id_order';
    
    protected $fillable = ['invoice_number', 'id_client', 'status', 'order_date', 'delivery_address', 'notes', 'is_deleted'];

    public function client() {
        return $this->belongsTo(Client::class, 'id_client');
    }

    public function evidences() {
        return $this->hasMany(Evidence::class, 'id_order');
    }
}