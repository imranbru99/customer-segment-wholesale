<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentWholesaleDiary extends Model
{
    protected $table = 'b0815_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'attachment_ref', 'next_step', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}
