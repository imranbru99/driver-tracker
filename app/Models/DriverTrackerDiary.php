<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerDiary extends Model
{
    protected $table = 'b0453_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'location_name', 'minutes_spent', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
