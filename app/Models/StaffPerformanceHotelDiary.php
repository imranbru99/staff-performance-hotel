<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelDiary extends Model
{
    protected $table = 'b0576_diary';

    protected $fillable = ['entry_title', 'location_name', 'entry_body', 'severity', 'attachment_ref', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
