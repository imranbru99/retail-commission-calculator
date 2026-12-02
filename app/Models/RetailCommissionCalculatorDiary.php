<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorDiary extends Model
{
    protected $table = 'b0035_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'entry_body', 'minutes_spent'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
