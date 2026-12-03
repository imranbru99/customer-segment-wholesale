<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleSupply extends Model
{
    protected $table = 'b0815_supply';

    protected $fillable = ['currency_code', 'pack_qty', 'last_cost', 'lead_days', 'preferred', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
