<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailFormBuilderDiary extends Model
{
    protected $table = 'b0076_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'entry_body', 'attachment_ref', 'minutes_spent'];

    protected $casts = ['follow_up_on' => 'date'];
}
