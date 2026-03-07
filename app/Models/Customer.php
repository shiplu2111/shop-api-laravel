<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Customer extends User
{
    /**
     * Ei model use korle shudhu 'customer' type data-i pawa jabe.
     */
    protected static function booted()
    {
        static::addGlobalScope('customer', function (Builder $builder) {
            $builder->where('user_type', 'customer');
        });
    }

    /**
     * Customer create korar somoy auto type set kora.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->user_type = 'customer';
        });
    }
}
