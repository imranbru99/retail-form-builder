<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderRecord extends Model
{
    protected $table = 'b0076_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'money_amount', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
