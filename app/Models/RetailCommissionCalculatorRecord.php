<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorRecord extends Model
{
    protected $table = 'b0035_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'reference_code', 'handler_name'];

    protected $casts = ['sold_on' => 'date'];
}
