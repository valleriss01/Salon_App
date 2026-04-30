<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLeave extends Model
{
    protected $fillable = [
        'master_id', 'start_date', 'end_date', 'reason', 'status', 'comment'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function master()
    {
        return $this->belongsTo(Master::class);
    }
}