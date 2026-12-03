<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerCash extends Model
{
    protected $table = 'b0226_cash';

    protected $fillable = ['payer_name', 'due_on', 'method_name', 'money_state', 'reference_code', 'chase_on'];

    protected $casts = ['due_on' => 'date', 'chase_on' => 'date'];
}
