<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleCash extends Model
{
    protected $table = 'b0815_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'issued_on', 'paid_amount', 'method_name'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
