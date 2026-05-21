<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherReport extends Model
{
    protected $fillable = ['region', 'condition', 'temperature_c', 'humidity', 'wind_speed_kph', 'rainfall_probability', 'advisory', 'forecast_date'];

    protected function casts(): array
    {
        return ['forecast_date' => 'date', 'temperature_c' => 'float', 'humidity' => 'integer', 'wind_speed_kph' => 'float', 'rainfall_probability' => 'integer'];
    }
}
