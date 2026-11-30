<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['product_id', 'quantity'];

    protected function casts(): array
    {
        return ['product_id' => 'integer', 'quantity' => 'integer'];
    }
}
