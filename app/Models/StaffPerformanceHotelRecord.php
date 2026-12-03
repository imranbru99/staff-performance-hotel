<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelRecord extends Model
{
    protected $table = 'b0576_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'priority_band', 'condition_note', 'source_name'];

    protected $casts = ['checked_in' => 'boolean'];
}
