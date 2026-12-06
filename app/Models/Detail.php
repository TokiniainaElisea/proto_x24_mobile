<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Detail extends Model
{
    //
    protected $fillable = [
        'size',
        'color',
        'matter',
        'sync_id',
        'synced_at'
    ];

    public function product(){
        return $this->hasOne(Product::class);
    }
}
