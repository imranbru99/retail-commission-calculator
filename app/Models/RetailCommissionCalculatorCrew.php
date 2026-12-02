<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorCrew extends Model
{
    protected $table = 'b0035_crew';

    protected $fillable = ['crew_name', 'role_title', 'skill_name', 'review_on', 'badge_code', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
