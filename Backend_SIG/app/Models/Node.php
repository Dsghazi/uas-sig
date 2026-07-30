<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Node extends Model
{
    protected $fillable = ['latitude', 'longitude'];

    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'route_node');
    }
}
