<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Syncable;

class Expense extends Model
{
    protected $fillable = [
        'label',
        'amount',
        'type',
        'note',
        'sync_id',
        'synced_at'
    ];
}