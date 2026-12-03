<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerCrew extends Model
{
    protected $table = 'b0453_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'phone_no', 'hired_on', 'skill_name'];

    protected $casts = ['hired_on' => 'date'];
}
