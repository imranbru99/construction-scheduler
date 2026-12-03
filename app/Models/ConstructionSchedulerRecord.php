<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerRecord extends Model
{
    protected $table = 'b0226_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'priority_band', 'window_start', 'tax_amount'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
