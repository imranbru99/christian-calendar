<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeastDay extends Model
{
    protected $table = 'feast_days';

    protected $fillable = ['feast_name', 'falls_on', 'rank_name', 'color_name', 'reading_ref', 'observed', 'notice'];

    protected $casts = ['falls_on' => 'date', 'observed' => 'boolean'];
}
