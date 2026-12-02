<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorSupply extends Model
{
    protected $table = 'b0035_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'preferred', 'min_order'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
