<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Syncable
{
    protected static function bootSyncable(): void
    {
        static::creating(function ($model) {
            if (empty($model->sync_id)) {
                $model->sync_id = (string) Str::uuid();
            }
        });
    }
}
