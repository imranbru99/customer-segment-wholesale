<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleRecord extends Model
{
    protected $table = 'b0815_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'window_start', 'tax_amount', 'approved_flag'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
