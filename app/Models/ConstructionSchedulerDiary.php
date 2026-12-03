<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerDiary extends Model
{
    protected $table = 'b0226_diary';

    protected $fillable = ['location_name', 'severity', 'witness_name', 'minutes_spent', 'next_step', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
