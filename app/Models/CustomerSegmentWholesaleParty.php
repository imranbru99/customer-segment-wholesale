<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleParty extends Model
{
    protected $table = 'b0815_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'quantity_count', 'handler_name', 'sequence_no'];

    protected $casts = [];
}
