<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerCrew extends Model
{
    protected $table = 'b0226_crew';

    protected $fillable = ['role_title', 'phone_no', 'hired_on', 'hours_week', 'active_crew', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
