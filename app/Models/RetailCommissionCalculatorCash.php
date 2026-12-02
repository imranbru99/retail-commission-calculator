<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCommissionCalculatorCash extends Model
{
    protected $table = 'b0035_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
