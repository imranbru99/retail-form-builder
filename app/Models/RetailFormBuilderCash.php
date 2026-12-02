<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderCash extends Model
{
    protected $table = 'b0076_cash';

    protected $fillable = ['money_title', 'issued_on', 'paid_amount', 'money_state', 'reference_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
