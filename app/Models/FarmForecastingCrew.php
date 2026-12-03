<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingCrew extends Model
{
    protected $table = 'b0541_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'skill_name', 'badge_code', 'emergency_name'];

    protected $casts = [];
}
