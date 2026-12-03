<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerRecord extends Model
{
    protected $table = 'b0453_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'run_note', 'opened_on', 'external_ref'];

    protected $casts = ['delivered' => 'boolean', 'opened_on' => 'date'];
}
