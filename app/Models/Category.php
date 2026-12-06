<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Category extends Model
{
    //
    protected $fillable = [
        'name_category',
        'sync_id',
        'synced_at'
    ];

    public function product(){
        return $this->hasMany(Product::class, 'category_id');
    }
}
