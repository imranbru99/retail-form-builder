<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderParty extends Model
{
    protected $table = 'b0076_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'opted_in', 'shopper_note', 'opened_on'];

    protected $casts = ['opted_in' => 'boolean', 'opened_on' => 'date'];
}
