<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorParty extends Model
{
    protected $table = 'b0035_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'since_on', 'account_note'];

    protected $casts = ['since_on' => 'date'];
}
