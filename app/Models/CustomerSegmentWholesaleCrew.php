<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleCrew extends Model
{
    protected $table = 'b0815_crew';

    protected $fillable = ['badge_code', 'language_name', 'shift_name', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
