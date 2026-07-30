<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Route extends Model
{
    protected $fillable = ['name', 'category'];

    public function nodes(): BelongsToMany 
    {
        return $this->belongsToMany(Node::class, 'route_node')
                    ->withPivot('sequence_order')
                    ->orderBy('pivot_sequence_order', 'asc');
    }
}
