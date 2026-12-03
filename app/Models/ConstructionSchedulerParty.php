<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionSchedulerParty extends Model
{
    protected $table = 'b0226_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'channel_name', 'condition_note', 'sequence_no'];

    protected $casts = [];
}
