<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Company extends Model
{
    protected $fillable = [
        'name',
        'legal_name',
        'address',
        'phone',
        'nif',
        'stat',
        'rcs',
        'sync_id',
        'synced_at'
    ];
}
