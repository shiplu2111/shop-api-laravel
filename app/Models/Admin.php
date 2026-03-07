<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Admin extends User
{
    /**
     * Ei model-er shob query-te auto 'admin' type filter hobe.
     */
    protected static function booted()
    {
        static::addGlobalScope('admin', function (Builder $builder) {
            $builder->where('user_type', 'admin');
        });
    }

    /**
     * Admin create korar somoy auto type set kora.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->user_type = 'admin';
        });
    }
}
