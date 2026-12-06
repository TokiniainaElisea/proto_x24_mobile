<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Numbering extends Model
{
    protected $fillable = [
        'order_prefix',
        'client_prefix',
        'product_prefix',
        'sync_id',
        'synced_at'
    ];
}
