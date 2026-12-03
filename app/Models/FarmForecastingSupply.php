<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingSupply extends Model
{
    protected $table = 'b0541_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'min_order', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['quality_ok' => 'boolean'];
}
