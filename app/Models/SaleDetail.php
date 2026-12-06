<?php

namespace App\Models;

use App\Models\Sales;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class SaleDetail extends Model
{
    protected $fillable = [
        'sales_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_line',
        'cost_price',
        'sync_id',
        'synced_at'
    ];

    public function sales(){
        return $this->belongsTo(Sales::class);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
