<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerSupply extends Model
{
    protected $table = 'b0226_supply';

    protected $fillable = ['item_name', 'last_cost', 'next_delivery', 'preferred', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
