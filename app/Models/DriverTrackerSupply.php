<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverTrackerSupply extends Model
{
    protected $table = 'b0453_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'next_delivery', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date'];
}
