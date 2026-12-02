<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderSupply extends Model
{
    protected $table = 'b0076_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'preferred', 'contact_name', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
