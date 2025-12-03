<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NominalRoll extends Model
{
    protected $table = 'nominal_roll';
    protected $fillable = [
        'name_of_satsang_place',
        'area',
        'jathedar_name',
        'driver_name',
        'type_of_vehicle',
        'vehicle_number',
        'place_of_sewa',
        'sewa_start_date',
        'sewa_end_date',
        'zone',
        'others',
    ];
}
