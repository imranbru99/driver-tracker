<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerParty extends Model
{
    protected $table = 'b0453_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'external_ref', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean'];
}
