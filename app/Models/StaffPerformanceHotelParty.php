<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelParty extends Model
{
    protected $table = 'b0576_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'priority_band', 'handler_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
