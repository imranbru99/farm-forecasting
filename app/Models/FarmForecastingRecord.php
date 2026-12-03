<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingRecord extends Model
{
    protected $table = 'b0541_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'owner_name', 'priority_band', 'condition_note'];

    protected $casts = [];
}
