<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelCrew extends Model
{
    protected $table = 'b0576_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'station_name', 'review_on', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
