<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class PortfolioItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['published' => 'boolean'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true)->orderBy('position')->orderBy('id');
    }
}
