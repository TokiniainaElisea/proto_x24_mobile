<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Mouvement extends Model
{
    //
    protected $fillable = [
        'enter_date',
        'initial_quantity',
        'in_stock',
        'provider_price',
        'product_id',
        'sync_id',
        'synced_at'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
