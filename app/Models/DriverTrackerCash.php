<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerCash extends Model
{
    protected $table = 'b0453_cash';

    protected $fillable = ['currency_code', 'money_note', 'method_name', 'money_state', 'chase_on', 'receipt_sent'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
