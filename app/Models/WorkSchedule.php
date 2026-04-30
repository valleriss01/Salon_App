<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    protected $fillable = ['master_id', 'day_of_week', 'start_time', 'end_time', 'is_working'];

    protected $casts = [
        'is_working' => 'boolean',
    ];

    public function master()
    {
        return $this->belongsTo(Master::class);
    }
}
