<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderCrew extends Model
{
    protected $table = 'b0076_crew';

    protected $fillable = ['crew_name', 'shift_name', 'station_name', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
