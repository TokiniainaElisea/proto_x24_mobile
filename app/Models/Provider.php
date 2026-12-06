<?php
namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Provider extends Model
{
    //
    protected $fillable = [
        'name_provider',
        'mail',
        'phone',
        'adress',
        'town',
        'pays',
        'name_contact',
        'note',
        'sync_id',
        'synced_at'
    ];

    public function product()
    {
        return $this->hasMany(Product::class);
    }
}